<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UangMasuk extends Model
{
    use HasFactory;

    // Pastikan field ini sesuai database
    protected $fillable = [
        'id_saldo', 
        'nominal', 
        'keterangan', 
        'tanggal_uang_masuk'
    ];

    // Relasi ke Saldo (foreign key bernama id_saldo)
    public function saldo()
    {
        return $this->belongsTo(Saldo::class, 'id_saldo');
    }
}