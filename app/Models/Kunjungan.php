<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    // status sengaja TIDAK dimasukkan fillable — cuma boleh diubah lewat
    // method panggil()/proses()/selesai() di controller, bukan lewat form biasa.
    protected $fillable = ['nama', 'asal_instansi', 'no_hp', 'email', 'keperluan', 'layanan_id'];

    protected static function booted()
    {
        static::creating(function ($kunjungan) {
            $terakhirHariIni = static::whereDate('created_at', today())->max('no_antrian');
            $kunjungan->no_antrian = ($terakhirHariIni ?? 0) + 1;
        });
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}