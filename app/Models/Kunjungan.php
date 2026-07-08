<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'asal_instansi', 'no_hp', 'keperluan'];

    // Otomatis mengisi no_antrian setiap ada data baru dibuat,
    // reset ke 1 lagi setiap tanggal berganti.
    protected static function booted()
    {
        static::creating(function ($kunjungan) {
            $terakhirHariIni = static::whereDate('created_at', today())->max('no_antrian');
            $kunjungan->no_antrian = ($terakhirHariIni ?? 0) + 1;
        });
    }
}