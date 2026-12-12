<?php

namespace App\Http\Controllers;

use App\Models\Concerns\HasAutoNumber;
use App\Models\DetailPenjualan;
use App\Models\Invoice;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Support\Fmt;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
            'TERKIRIM' => Penjualan::where('status_kirim', 'TERKIRIM')->count(),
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

        $penjualan = DB::transaction(function () use ($validated) {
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
                'status_kirim' => 'BELUM_KIRIM',
                'tgl_kirim' => null,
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

            return $penjualan;
        });

        Log::info('penjualan.created', [
            'actor_id' => Auth::id(),
            'penjualan_id' => $penjualan->id,
            'no_jual' => $penjualan->no_jual,
            'total' => (float) $penjualan->total,
        ]);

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
     * Guard BR-04 (Proses Bisnis Orinamia):
     * Pengiriman (TERKIRIM) diizinkan setelah Tagihan Tahap 1 (DP) lunas.
     * Tanggal kirim disimpan pada pesanan dan jatuh tempo Invoice Pelunasan otomatis dihitung
     * 14 hari kerja setelah tanggal kirim (tetap dapat disesuaikan per klien oleh admin).
     */
    private function guardAndMarkTerkirim(Request $request, Penjualan $penjualan)
    {
        $penjualan->load('invoices.pembayarans');

        if ($penjualan->isTerkirim()) {
            $message = 'Pesanan ini sudah ditandai TERKIRIM pada '.Fmt::tglPendek($penjualan->tgl_kirim).'.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        if (! $penjualan->isDpLunas()) {
            $message = 'Pesanan tidak dapat ditandai TERKIRIM sebelum Tagihan Tahap 1 (DP) lunas (status saat ini: '.$penjualan->status_label.').';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $validated = $request->validate([
            'tgl_kirim' => ['nullable', 'date'],
            'ln_jatuh_tempo' => ['nullable', 'date', 'after_or_equal:tgl_kirim'],
        ], [
            'ln_jatuh_tempo.after_or_equal' => 'Jatuh tempo pelunasan tidak boleh lebih awal dari tanggal pengiriman.',
        ]);

        $tglKirim = $validated['tgl_kirim'] ?? now()->toDateString();
        $lnJatuhTempo = $validated['ln_jatuh_tempo'] ?? Penjualan::defaultPelunasanDueDate($tglKirim, 14);

        $pelunasanUpdated = false;

        DB::transaction(function () use ($penjualan, $tglKirim, $lnJatuhTempo, &$pelunasanUpdated) {
            $penjualan->update([
                'status_kirim' => 'TERKIRIM',
                'tgl_kirim' => $tglKirim,
            ]);

            $invoiceLN = $penjualan->invoices->firstWhere('jenis', 'PELUNASAN');
            if ($invoiceLN && $invoiceLN->status !== 'LUNAS') {
                $invoiceLN->update(['jatuh_tempo' => $lnJatuhTempo]);
                $pelunasanUpdated = true;
            }
        });

        $penjualan->refresh();

        Log::info('penjualan.shipped', [
            'actor_id' => Auth::id(),
            'penjualan_id' => $penjualan->id,
            'no_jual' => $penjualan->no_jual,
            'tgl_kirim' => $tglKirim,
            'ln_jatuh_tempo' => $pelunasanUpdated ? $lnJatuhTempo : null,
        ]);

        $successMsg = $pelunasanUpdated
            ? 'Pesanan ditandai TERKIRIM ('.Fmt::tglPendek($tglKirim).'). Jatuh tempo Invoice Pelunasan diatur ke '.Fmt::tglPendek($lnJatuhTempo).'.'
            : 'Pesanan ditandai TERKIRIM pada '.Fmt::tglPendek($tglKirim).'.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $successMsg,
                'status' => $penjualan->status,
                'status_kirim' => $penjualan->status_kirim,
                'tgl_kirim' => $penjualan->tgl_kirim?->toDateString(),
                'ln_jatuh_tempo' => $pelunasanUpdated ? $lnJatuhTempo : null,
            ]);
        }

        return back()
            ->with('success', $successMsg)
            ->with('celebration', [
                'type' => 'terkirim',
                'title' => 'Pesanan Ditandai Terkirim',
                'subtitle' => $penjualan->no_jual.' dikirim '.Fmt::tglPendek($tglKirim).($pelunasanUpdated ? ' | JT Pelunasan '.Fmt::tglPendek($lnJatuhTempo) : ''),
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

        if ($penjualan->isTerkirim() || $hasPayments) {
            return back()->with('error', 'Pesanan tidak dapat dihapus karena sudah memiliki pembayaran tercatat atau berstatus Terkirim.');
        }

        $noJual = $penjualan->no_jual;

        try {
            DB::transaction(function () use ($penjualan) {
                $penjualan->details()->delete();
                $penjualan->invoices()->delete();
                $penjualan->delete();
            });
        } catch (QueryException) {
            return back()->with('error', 'Pesanan tidak dapat dihapus karena masih terikat dengan data transaksi lain.');
        }

        Log::info('penjualan.deleted', [
            'actor_id' => Auth::id(),
            'no_jual' => $noJual,
        ]);

        return redirect()->route('penjualan.index')
            ->with('success', 'Transaksi pesanan '.$noJual.' berhasil dihapus.');
    }
}
