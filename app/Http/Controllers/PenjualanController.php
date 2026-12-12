<?php

namespace App\Http\Controllers;

use App\Models\Concerns\HasAutoNumber;
use App\Models\DetailPenjualan;
use App\Models\Invoice;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    use HasAutoNumber;

    /**
     * Daftar penjualan (Meja Kerja 60/40 dengan pencarian & filter status)
     */
    public function index(Request $request)
    {
        $status = (string) $request->get('status', 'ALL');
        $search = trim((string) $request->get('q', ''));

        $query = Penjualan::with(['pelanggan', 'user', 'details', 'invoices.pembayarans'])
            ->byStatus($status);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('no_jual', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($pq) use ($search) {
                        $pq->where('nama', 'like', "%{$search}%")
                            ->orWhere('no_pelanggan', 'like', "%{$search}%");
                    });
            });
        }

        $penjualans = $query
            ->orderByDesc('tgl_jual')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $pelanggans = Pelanggan::where('is_active', true)->orderBy('nama')->get();

        $rawCounts = Penjualan::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'ALL' => (int) $rawCounts->sum(),
            'BELUM_BAYAR' => (int) ($rawCounts['BELUM_BAYAR'] ?? 0),
            'DP_LUNAS' => (int) ($rawCounts['DP_LUNAS'] ?? 0),
            'LUNAS' => (int) ($rawCounts['LUNAS'] ?? 0),
            'TERKIRIM' => (int) ($rawCounts['TERKIRIM'] ?? 0),
        ];

        return view('penjualan.index', compact('penjualans', 'pelanggans', 'status', 'search', 'statusCounts'));
    }

    /**
     * Detail pesanan (Lembar Rincian Pesanan)
     */
    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['pelanggan', 'user', 'details', 'invoices.pembayarans']);

        return view('penjualan.show', compact('penjualan'));
    }

    /**
     * Cetak Lembar Rincian Pesanan untuk tim potong & jahit produksi atelier (FR-INV-02 / DEF-12)
     */
    public function cetak(Penjualan $penjualan)
    {
        $penjualan->load(['pelanggan', 'user', 'details', 'invoices.pembayarans']);

        return view('penjualan.cetak', compact('penjualan'));
    }

    /**
     * Form buat pesanan baru
     */
    public function create()
    {
        $pelanggans = Pelanggan::where('is_active', true)->orderBy('nama')->get();
        $noJual = Penjualan::nextNoPenjualan();
        $today = now()->toDateString();
        $defaultDP = 50;

        return view('penjualan.create', compact('pelanggans', 'noJual', 'today', 'defaultDP'));
    }

    /**
     * Simpan pesanan baru beserta invoice DP dan Pelunasan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'tgl_jual' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.nama_item' => ['required', 'string', 'max:150'],
            'items.*.ukuran' => ['nullable', 'string', 'max:50'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.harga_satuan' => ['required', 'numeric', 'min:0'],
            'dp_persen' => ['required', 'numeric', 'min:1', 'max:100'],
            'dp_jatuh_tempo' => ['required', 'date'],
            'ln_jatuh_tempo' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated) {
            $total = 0;
            foreach ($validated['items'] as $item) {
                $total += (float) $item['qty'] * (float) $item['harga_satuan'];
            }

            $period = now()->format('Ym');
            $noJual = Penjualan::nextNoPenjualan($period);

            $penjualan = Penjualan::create([
                'no_jual' => $noJual,
                'pelanggan_id' => $validated['pelanggan_id'],
                'user_id' => Auth::id(),
                'tgl_jual' => $validated['tgl_jual'],
                'total' => $total,
                'paid' => 0,
                'balance_due' => $total,
                'status' => 'BELUM_BAYAR',
            ]);

            foreach ($validated['items'] as $item) {
                $subtotal = (float) $item['qty'] * (float) $item['harga_satuan'];
                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'nama_item' => $item['nama_item'],
                    'ukuran' => $item['ukuran'] ?? null,
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $subtotal,
                ]);
            }

            $dpPersen = (float) $validated['dp_persen'];
            $dpJumlah = round($total * ($dpPersen / 100), 2);
            $lnJumlah = round($total - $dpJumlah, 2);

            $noDP = Penjualan::nextNoInvoiceDP($period);
            Invoice::create([
                'penjualan_id' => $penjualan->id,
                'jenis' => 'DP',
                'nomor' => $noDP,
                'jumlah' => $dpJumlah,
                'jatuh_tempo' => $validated['dp_jatuh_tempo'],
                'status' => 'BELUM_BAYAR',
            ]);

            $noLN = Penjualan::nextNoInvoicePelunasan($period);
            Invoice::create([
                'penjualan_id' => $penjualan->id,
                'jenis' => 'PELUNASAN',
                'nomor' => $noLN,
                'jumlah' => $lnJumlah,
                'jatuh_tempo' => $validated['ln_jatuh_tempo'],
                'status' => $lnJumlah <= 0 ? 'LUNAS' : 'BELUM_BAYAR',
            ]);
        });

        return redirect()->route('penjualan.index')
            ->with('success', 'Pesanan berhasil dicatat beserta Invoice DP dan Invoice Pelunasan.');
    }

    /**
     * Tandai pesanan sebagai TERKIRIM dengan guard ketat BR-04 (DEF-10)
     */
    public function tandaiTerkirim(Request $request, Penjualan $penjualan)
    {
        return $this->guardAndMarkTerkirim($request, $penjualan);
    }

    /**
     * Update status pesanan dengan guard ketat BR-04 (DEF-10)
     */
    public function updateStatus(Request $request, Penjualan $penjualan)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:TERKIRIM'],
        ]);

        if ($validated['status'] === 'TERKIRIM') {
            return $this->guardAndMarkTerkirim($request, $penjualan);
        }

        return back()->with('error', 'Perubahan status tidak diizinkan secara manual.');
    }

    /**
     * Guard BR-04: Status TERKIRIM hanya diizinkan bila seluruh invoice LUNAS dan sisa piutang Rp 0.
     */
    private function guardAndMarkTerkirim(Request $request, Penjualan $penjualan)
    {
        $penjualan->load('invoices.pembayarans');

        $allInvoicesPaid = $penjualan->invoices->isNotEmpty()
            && $penjualan->invoices->every(fn (Invoice $inv) => $inv->status === 'LUNAS' && $inv->sisaTagihan() <= 0);

        $isFullyPaid = $penjualan->status === 'LUNAS'
            && (float) $penjualan->balance_due <= 0
            && $allInvoicesPaid;

        if (! $isFullyPaid) {
            $message = 'Pesanan tidak dapat ditandai TERKIRIM karena pembayaran belum lunas sepenuhnya (status saat ini: '.$penjualan->status_label.').';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $penjualan->update(['status' => 'TERKIRIM']);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Status pesanan diperbarui menjadi TERKIRIM.']);
        }

        return back()
            ->with('success', 'Status pesanan diperbarui menjadi TERKIRIM.')
            ->with('celebration', [
                'type' => 'terkirim',
                'title' => 'Pesanan Ditandai Terkirim',
                'subtitle' => $penjualan->no_jual.' telah diserahkan ke pelanggan.',
                'amount' => 'TERKIRIM',
            ]);
    }

    /**
     * Hapus transaksi penjualan khusus Admin dengan proteksi integritas data (DEF-13)
     */
    public function destroy(Penjualan $penjualan)
    {
        $penjualan->load('invoices.pembayarans');

        $hasPayments = (float) $penjualan->paid > 0
            || $penjualan->invoices->contains(fn (Invoice $inv) => $inv->pembayarans->isNotEmpty());

        if ($penjualan->status === 'TERKIRIM' || $hasPayments) {
            return back()->with('error', 'Pesanan tidak dapat dihapus karena sudah memiliki pembayaran tercatat atau berstatus Terkirim.');
        }

        try {
            DB::transaction(function () use ($penjualan) {
                $penjualan->details()->delete();
                $penjualan->invoices()->delete();
                $penjualan->delete();
            });
        } catch (QueryException) {
            return back()->with('error', 'Pesanan tidak dapat dihapus karena masih terikat dengan data transaksi lain.');
        }

        return redirect()->route('penjualan.index')
            ->with('success', 'Transaksi pesanan '.$penjualan->no_jual.' berhasil dihapus.');
    }
}
