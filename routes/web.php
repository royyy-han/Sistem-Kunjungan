<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LayananController;
use Illuminate\Support\Facades\Route;

// Halaman utama - form Buku Tamu (tanpa login, buat tamu scan QR)
Route::get('/', [KunjunganController::class, 'index'])->name('kunjungan.form');
Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');

// Papan Antrian - publik, buat ditampilkan di layar ruang tunggu
Route::get('/papan-antrian', [KunjunganController::class, 'papanAntrian'])->name('papan.antrian');

Route::get('/dashboard', [KunjunganController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/antrian/{kunjungan}/panggil', [KunjunganController::class, 'panggil'])->name('kunjungan.panggil');
    Route::post('/antrian/{kunjungan}/proses', [KunjunganController::class, 'proses'])->name('kunjungan.proses');
    Route::post('/antrian/{kunjungan}/selesai', [KunjunganController::class, 'selesai'])->name('kunjungan.selesai');

    Route::get('/daftar-kunjungan', [KunjunganController::class, 'daftar'])->name('kunjungan.daftar');
    Route::get('/export-excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.export.excel');
    Route::get('/export-pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.export.pdf');

    Route::get('/data-kunjungan/create', [KunjunganController::class, 'create'])->name('kunjungan.create');
    Route::post('/data-kunjungan', [KunjunganController::class, 'storeAdmin'])->name('kunjungan.store.admin');
    Route::get('/data-kunjungan/{kunjungan}/edit', [KunjunganController::class, 'edit'])->name('kunjungan.edit');
    Route::put('/data-kunjungan/{kunjungan}', [KunjunganController::class, 'update'])->name('kunjungan.update');
    Route::delete('/data-kunjungan/{kunjungan}', [KunjunganController::class, 'destroy'])->name('kunjungan.destroy');

    Route::get('/kelola-layanan', [LayananController::class, 'index'])->name('layanan.index');
    Route::post('/kelola-layanan', [LayananController::class, 'store'])->name('layanan.store');
    Route::get('/kelola-layanan/{layanan}/edit', [LayananController::class, 'edit'])->name('layanan.edit');
    Route::put('/kelola-layanan/{layanan}', [LayananController::class, 'update'])->name('layanan.update');
    Route::delete('/kelola-layanan/{layanan}', [LayananController::class, 'destroy'])->name('layanan.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';