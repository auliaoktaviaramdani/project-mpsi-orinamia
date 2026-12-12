<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public static function jenisTersedia(?string $role): array
    {
        return $role === 'owner'
            ? ['penjualan', 'pembelian', 'piutang']
            : ['penjualan', 'piutang'];
    }

    private function getRows(string $jenis, string $dari, string $sampai, string $search = '')
    {
        // Filter pencarian (Revisi #14): nomor transaksi + nama pihak terkait
        $cariJual = function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('no_jual', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($pq) use ($search) {
                        $pq->where('nama', 'like', "%{$search}%")
                            ->orWhere('no_pelanggan', 'like', "%{$search}%");
                    });
            });
        };

        $cariBeli = function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('no_beli', 'like', "%{$search}%")
                    ->orWhere('no_faktur', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($sq) use ($search) {
                        $sq->where('nama', 'like', "%{$search}%")
                            ->orWhere('no_supplier', 'like', "%{$search}%");
                    });
            });
        };

        // Revisi #13: semua urutan DESC (terbaru di atas), id sebagai pembeda tanggal yang sama
        return match ($jenis) {
            'penjualan' => Penjualan::with(['pelanggan', 'invoiceDP', 'invoicePelunasan'])
                ->whereBetween('tgl_jual', [$dari, $sampai])
                ->when($search !== '', $cariJual)
                ->orderByDesc('tgl_jual')
                ->orderByDesc('id')
                ->get(),

            'pembelian' => Pembelian::with('supplier')
                ->whereBetween('tgl_beli', [$dari, $sampai])
                ->when($search !== '', $cariBeli)
                ->orderByDesc('tgl_beli')
                ->orderByDesc('id')
                ->get(),

            'piutang' => Penjualan::with(['pelanggan', 'invoiceDP', 'invoicePelunasan'])
                ->whereIn('status', ['BELUM_BAYAR', 'DP_LUNAS', 'LUNAS'])
                ->where('balance_due', '>', 0)
                ->whereBetween('tgl_jual', [$dari, $sampai])
                ->when($search !== '', $cariJual)
                ->orderByDesc('tgl_jual')
                ->orderByDesc('id')
                ->get(),

            default => collect(),
        };
    }

    public function index(Request $request)
    {
        $today = now()->toDateString();
        $firstOfMonth = now()->startOfMonth()->toDateString();

        $jenisTersedia = self::jenisTersedia(auth()->user()->role);

        $jenis = $request->input('jenis', 'penjualan');
        $dari = $request->input('dari', $firstOfMonth);
        $sampai = $request->input('sampai', $today);
        $search = trim((string) $request->input('q', ''));

        // Jenis valid tetapi tidak diizinkan untuk role ini -> 403
        if (in_array($jenis, ['penjualan', 'pembelian', 'piutang']) && ! in_array($jenis, $jenisTersedia)) {
            abort(403, 'Anda tidak memiliki akses ke jenis laporan ini.');
        }

        if (! in_array($jenis, $jenisTersedia)) {
            $jenis = 'penjualan';
        }

        $rows = $this->getRows($jenis, $dari, $sampai, $search);

        return view('laporan.index', compact('jenis', 'dari', 'sampai', 'rows', 'jenisTersedia', 'search'));
    }

    public function show(Request $request)
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:penjualan,pembelian,piutang'],
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'gte:dari'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $jenis = $validated['jenis'];

        if (! in_array($jenis, self::jenisTersedia(auth()->user()->role))) {
            abort(403, 'Anda tidak memiliki akses ke jenis laporan ini.');
        }

        $dari = $validated['dari'];
        $sampai = $validated['sampai'];

        $search = trim((string) ($validated['q'] ?? ''));
        $rows = $this->getRows($jenis, $dari, $sampai, $search);

        return view('laporan.cetak', compact('jenis', 'dari', 'sampai', 'rows', 'search'));
    }
}
