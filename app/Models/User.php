<?php

namespace App\Models;

use App\Models\Concerns\HasAutoNumber;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasAutoNumber, Notifiable;

    protected $table = 'users';

    protected $fillable = ['username', 'password', 'name', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }

    public function pembelians()
    {
        return $this->hasMany(Pembelian::class);
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Apakah akun sudah tercatat pada transaksi penjualan, pembelian, atau pembayaran?
     */
    public function digunakan(): bool
    {
        return $this->penjualans()->exists()
            || $this->pembelians()->exists()
            || $this->pembayarans()->exists();
    }
}
