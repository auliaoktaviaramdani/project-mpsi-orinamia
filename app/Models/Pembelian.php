<?php

namespace App\Models;

use App\Models\Concerns\HasAutoNumber;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasAutoNumber;

    protected $table = 'pembelian';

    protected $fillable = ['no_beli', 'supplier_id', 'user_id', 'no_faktur', 'foto_faktur', 'tgl_beli', 'total_beli'];

    protected function casts(): array
    {
        return [
            'tgl_beli' => 'date',
            'total_beli' => 'decimal:2',
        ];
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    /**
     * URL publik bukti faktur (null jika belum diunggah).
     * Memakai asset() agar tetap benar saat diakses via IP LAN.
     */
    public function getFotoFakturUrlAttribute(): ?string
    {
        return $this->foto_faktur ? asset('storage/'.$this->foto_faktur) : null;
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailBeli::class);
    }
}
