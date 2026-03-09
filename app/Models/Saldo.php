<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Saldo extends Model
{
    use HasFactory;

    protected $fillable = ['nama_e_wallet', 'total'];

    // Relasi ke UangMasuk
    public function uangMasuk()
    {
        return $this->hasMany(UangMasuk::class);
    }

    /**
     * Relasi ke tabel pengeluaran (UangKeluar) menggunakan foreign key id_saldo
     */
    public function uangKeluar()
    {
        return $this->hasMany(UangKeluar::class, 'id_saldo');
    }
}