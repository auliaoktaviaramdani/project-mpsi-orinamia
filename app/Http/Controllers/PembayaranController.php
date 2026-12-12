<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Support\Fmt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PembayaranController extends Controller
{
    /**
     * Catat pembayaran untuk sebuah invoice dengan validasi anti-overpayment ketat (DEF-08 / BR-05)
     * serta urutan termin wajib (Tagihan Tahap 1 / DP wajib lunas sebelum Tahap 2 / Pelunasan).
     */
    public function store(Request $request, Invoice $invoice)
    {
        $invoice->load('pembayarans', 'penjualan.invoices.pembayarans');

        // Guard Urutan Termin: Tagihan Tahap 2 (Pelunasan) tidak boleh dibayar sebelum Tahap 1 (DP) Lunas
        if ($invoice->jenis === 'PELUNASAN') {
            $invoiceDP = $invoice->penjualan?->invoices?->firstWhere('jenis', 'DP');
            if ($invoiceDP && ($invoiceDP->status !== 'LUNAS' || round($invoiceDP->sisaTagihan(), 2) > 0)) {
                $msg = 'Tagihan Tahap 1 (Uang Muka / DP) wajib dilunasi terlebih dahulu sebelum mencatat pembayaran Tahap 2 (Pelunasan).';
                if ($request->expectsJson()) {
                    return response()->json(['message' => $msg], 422);
                }

                return back()->with('error', $msg);
            }
        }

        $sisa = round($invoice->sisaTagihan(), 2);

        if ($sisa <= 0) {
            $msg = 'Invoice ini sudah lunas dan tidak memiliki sisa tagihan.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'min:1', 'max:'.$sisa],
        ], [
            'jumlah.min' => 'Nominal pembayaran minimal Rp 1 dan tidak boleh bernilai negatif.',
            'jumlah.max' => 'Jumlah pembayaran melebihi sisa tagihan invoice ('.Fmt::rp($sisa).').',
        ]);

        $result = DB::transaction(function () use ($invoice, $validated) {
            $lockedInvoice = Invoice::whereKey($invoice->id)
                ->lockForUpdate()
                ->with('pembayarans', 'penjualan.invoices.pembayarans')
                ->firstOrFail();

            if ($lockedInvoice->jenis === 'PELUNASAN') {
                $lockedDP = Invoice::where('penjualan_id', $lockedInvoice->penjualan_id)
                    ->where('jenis', 'DP')
                    ->lockForUpdate()
                    ->with('pembayarans')
                    ->first();

                if ($lockedDP && ($lockedDP->status !== 'LUNAS' || round($lockedDP->sisaTagihan(), 2) > 0)) {
                    return ['blocked' => 'dp_unpaid'];
                }
            }

            $sisaAktual = round($lockedInvoice->sisaTagihan(), 2);
            if ((float) $validated['jumlah'] > $sisaAktual) {
                return ['blocked' => 'overpay'];
            }

            Pembayaran::create([
                'invoice_id' => $lockedInvoice->id,
                'tanggal' => $validated['tanggal'],
                'jumlah' => round((float) $validated['jumlah'], 2),
                'user_id' => Auth::id(),
            ]);

            $penjualan = $lockedInvoice->penjualan;
            $penjualan->load('invoices.pembayarans');
            $penjualan->recalculateTotalsAndStatus();
            $lockedInvoice->refresh();
            $penjualan->refresh();

            return [
                'blocked' => null,
                'invoice' => $lockedInvoice,
                'penjualan' => $penjualan,
            ];
        });

        if (($result['blocked'] ?? null) === 'dp_unpaid') {
            $msg = 'Tagihan Tahap 1 (Uang Muka / DP) wajib dilunasi terlebih dahulu sebelum mencatat pembayaran Tahap 2 (Pelunasan).';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        if (($result['blocked'] ?? null) === 'overpay') {
            $msg = 'Jumlah pembayaran melebihi sisa tagihan invoice ('.Fmt::rp($sisa).').';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $penjualan = $result['penjualan'];
        $lockedInvoice = $result['invoice'];
        $isOrderLunas = $penjualan->status === 'LUNAS';
        $isInvoiceLunas = $lockedInvoice->status === 'LUNAS';

        Log::info('pembayaran.recorded', [
            'actor_id' => Auth::id(),
            'penjualan_id' => $penjualan->id,
            'no_jual' => $penjualan->no_jual,
            'invoice_id' => $lockedInvoice->id,
            'jenis' => $lockedInvoice->jenis,
            'jumlah' => round((float) $validated['jumlah'], 2),
            'status_pesanan' => $penjualan->status,
        ]);

        $celebration = [
            'type' => $isOrderLunas ? 'lunas' : 'payment',
            'title' => $isOrderLunas
                ? 'Pesanan Resmi Lunas'
                : ($isInvoiceLunas ? 'Invoice '.$lockedInvoice->jenis.' Lunas' : 'Pembayaran Berhasil Dicatat'),
            'subtitle' => $penjualan->no_jual.' | '.Fmt::rp($validated['jumlah']).($isOrderLunas ? ' (Sisa piutang Rp 0)' : ' terverifikasi'),
            'amount' => Fmt::rp($validated['jumlah']),
        ];

        return back()
            ->with('success', 'Pembayaran sebesar '.Fmt::rp($validated['jumlah']).' berhasil dicatat.')
            ->with('celebration', $celebration);
    }
}
