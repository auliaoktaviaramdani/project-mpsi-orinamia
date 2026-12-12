<?php

namespace App\Models;

use App\Models\Concerns\HasAutoNumber;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasAutoNumber;

    protected $table = 'penjualan';

    protected $fillable = [
        'no_jual', 'pelanggan_id', 'user_id',
        'tgl_jual', 'total', 'paid', 'balance_due', 'status',
        'status_kirim', 'tgl_kirim',
    ];

    protected function casts(): array
    {
        return [
            'tgl_jual' => 'date',
            'tgl_kirim' => 'date',
            'total' => 'decimal:2',
            'paid' => 'decimal:2',
            'balance_due' => 'decimal:2',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function invoiceDP()
    {
        return $this->hasOne(Invoice::class)->where('jenis', 'DP');
    }

    public function invoicePelunasan()
    {
        return $this->hasOne(Invoice::class)->where('jenis', 'PELUNASAN');
    }

    // -------------------------------------------------------------------------
    // Business Logic
    // -------------------------------------------------------------------------

    /**
     * Hitung ulang paid, balance_due, dan status pembayaran dari data pembayaran aktual.
     * Status pembayaran (BELUM_BAYAR -> DP_LUNAS -> LUNAS) terpisah dari status_kirim (BELUM_KIRIM / TERKIRIM),
     * sehingga pesanan yang sudah terkirim tetap dapat dilunasi dan tetap terpantau pada piutang sampai lunas.
     */
    public function recalculateTotalsAndStatus(): void
    {
        $this->loadMissing('invoices.pembayarans');

        $totalPaid = 0;
        foreach ($this->invoices as $invoice) {
            $invoice->refresh();
            $invoice->load('pembayarans');
            $invPaid = round((float) $invoice->pembayarans->sum('jumlah'), 2);

            if ($invPaid >= round((float) $invoice->jumlah, 2)) {
                $invoice->status = 'LUNAS';
            } else {
                $invoice->status = 'BELUM_BAYAR';
            }
            $invoice->save();

            $totalPaid += $invPaid;
        }

        $this->paid = round($totalPaid, 2);
        $this->balance_due = round(max(0, (float) $this->total - $totalPaid), 2);

        $dpInvoice = $this->invoices->firstWhere('jenis', 'DP');
        $lnInvoice = $this->invoices->firstWhere('jenis', 'PELUNASAN');

        if ($lnInvoice && $lnInvoice->status === 'LUNAS' && (! $dpInvoice || $dpInvoice->status === 'LUNAS')) {
            $this->status = 'LUNAS';
        } elseif ($dpInvoice && $dpInvoice->status === 'LUNAS') {
            $this->status = 'DP_LUNAS';
        } else {
            $this->status = 'BELUM_BAYAR';
        }

        $this->save();
    }

    /**
     * Hitung jatuh tempo pelunasan default (14 hari kerja Senin-Jumat setelah tanggal kirim).
     */
    public static function defaultPelunasanDueDate(string|CarbonInterface $tglKirim, int $workdays = 14): string
    {
        return Carbon::parse($tglKirim)->addWeekdays($workdays)->toDateString();
    }

    public function isTerkirim(): bool
    {
        return $this->status_kirim === 'TERKIRIM';
    }

    public function isDpLunas(): bool
    {
        $this->loadMissing('invoices.pembayarans');
        $dpInvoice = $this->invoices->firstWhere('jenis', 'DP');

        if (! $dpInvoice) {
            return true;
        }

        return $dpInvoice->status === 'LUNAS' && round($dpInvoice->sisaTagihan(), 2) <= 0;
    }

    public function canBeShipped(): bool
    {
        return ! $this->isTerkirim() && $this->isDpLunas();
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeByStatus($query, string $status)
    {
        if ($status === 'TERKIRIM') {
            return $query->where('status_kirim', 'TERKIRIM');
        }

        if ($status && $status !== 'ALL') {
            return $query->where('status', $status);
        }

        return $query;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'DP_LUNAS' => 'DP Lunas',
            'LUNAS' => 'Lunas',
            default => 'Belum Bayar',
        };
    }

    public function getStatusKirimLabelAttribute(): string
    {
        return $this->isTerkirim() ? 'Terkirim' : 'Belum Dikirim';
    }

    public function getTotalHargaAttribute(): float
    {
        return (float) $this->total;
    }

    public function getDpAttribute(): float
    {
        return (float) ($this->invoiceDP?->jumlah ?? 0);
    }

    public function getPelunasanAttribute(): float
    {
        return (float) ($this->invoicePelunasan?->jumlah ?? 0);
    }
}
