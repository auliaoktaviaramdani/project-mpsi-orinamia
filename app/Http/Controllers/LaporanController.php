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

    private function getRows(string $jenis, string $dari, string $sampai)
    {
        return match ($jenis) {
            'penjualan' => Penjualan::with(['pelanggan', 'invoiceDP', 'invoicePelunasan'])
                ->whereBetween('tgl_jual', [$dari, $sampai])
                ->orderBy('tgl_jual', 'desc')
                ->get(),

            'pembelian' => Pembelian::with('supplier')
                ->whereBetween('tgl_beli', [$dari, $sampai])
                ->orderBy('tgl_beli', 'desc')
                ->get(),

            'piutang' => Penjualan::with(['pelanggan', 'invoiceDP', 'invoicePelunasan'])
                ->whereIn('status', ['BELUM_BAYAR', 'DP_LUNAS', 'LUNAS'])
                ->where('balance_due', '>', 0)
                ->whereBetween('tgl_jual', [$dari, $sampai])
                ->orderBy('tgl_jual', 'desc')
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

        // Jenis valid tetapi tidak diizinkan untuk role ini -> 403
        if (in_array($jenis, ['penjualan', 'pembelian', 'piutang']) && ! in_array($jenis, $jenisTersedia)) {
            abort(403, 'Anda tidak memiliki akses ke jenis laporan ini.');
        }

        if (! in_array($jenis, $jenisTersedia)) {
            $jenis = 'penjualan';
        }

        $rows = $this->getRows($jenis, $dari, $sampai);

        return view('laporan.index', compact('jenis', 'dari', 'sampai', 'rows', 'jenisTersedia'));
    }

    public function show(Request $request)
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:penjualan,pembelian,piutang'],
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'gte:dari'],
        ]);

        $jenis = $validated['jenis'];

        if (! in_array($jenis, self::jenisTersedia(auth()->user()->role))) {
            abort(403, 'Anda tidak memiliki akses ke jenis laporan ini.');
        }

        $dari = $validated['dari'];
        $sampai = $validated['sampai'];

        $rows = $this->getRows($jenis, $dari, $sampai);

        return view('laporan.cetak', compact('jenis', 'dari', 'sampai', 'rows'));
    }
}
