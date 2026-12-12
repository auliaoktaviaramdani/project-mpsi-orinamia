<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;

trait HasAutoNumber
{
    /**
     * Generate nomor urut untuk entitas statis (Pelanggan, Supplier, Bahan Baku).
     * Menggunakan lockForUpdate() dan perbandingan numerik agar aman dari race condition
     * serta urutan string saat melewati 999 (mis. PL-1000).
     * Format: PREFIX-NNN  (e.g. PL-001, SP-001, BB-001)
     */
    protected static function generateStaticNumber(string $prefix, string $column, string $table): string
    {
        $codes = DB::table($table)
            ->where($column, 'like', "{$prefix}-%")
            ->lockForUpdate()
            ->pluck($column);

        $max = 0;
        foreach ($codes as $code) {
            $parts = explode('-', (string) $code);
            $num = (int) end($parts);
            if ($num > $max) {
                $max = $num;
            }
        }

        return $prefix.'-'.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Generate nomor urut berbasis bulan/tahun (Penjualan, Pembelian, Invoice).
     * Menggunakan lockForUpdate() dan perbandingan numerik agar aman dari race condition.
     * Format: PREFIX-YYYYMM-NNN  (e.g. PJ-202610-001)
     */
    protected static function generateMonthlyNumber(string $prefix, string $column, string $table, ?string $period = null): string
    {
        $period = $period ?? now()->format('Ym');

        $codes = DB::table($table)
            ->where($column, 'like', "{$prefix}-{$period}-%")
            ->lockForUpdate()
            ->pluck($column);

        $max = 0;
        foreach ($codes as $code) {
            $parts = explode('-', (string) $code);
            $num = (int) end($parts);
            if ($num > $max) {
                $max = $num;
            }
        }

        return $prefix.'-'.$period.'-'.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    // -------------------------------------------------------------------------
    // Shortcut statics per entitas
    // -------------------------------------------------------------------------

    public static function nextNoPelanggan(): string
    {
        return static::generateStaticNumber('PL', 'no_pelanggan', 'pelanggan');
    }

    public static function nextNoSupplier(): string
    {
        return static::generateStaticNumber('SP', 'no_supplier', 'supplier');
    }

    public static function nextNoBahan(): string
    {
        return static::generateStaticNumber('BB', 'no_bahan', 'bahan_baku');
    }

    public static function nextNoPenjualan(?string $period = null): string
    {
        return static::generateMonthlyNumber('PJ', 'no_jual', 'penjualan', $period);
    }

    public static function nextNoPembelian(?string $period = null): string
    {
        return static::generateMonthlyNumber('PB', 'no_beli', 'pembelian', $period);
    }

    public static function nextNoInvoiceDP(?string $period = null): string
    {
        return static::generateMonthlyNumber('INV-DP', 'nomor', 'invoice', $period);
    }

    public static function nextNoInvoicePelunasan(?string $period = null): string
    {
        return static::generateMonthlyNumber('INV-LN', 'nomor', 'invoice', $period);
    }
}
