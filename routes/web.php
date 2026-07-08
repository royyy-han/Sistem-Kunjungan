<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KunjunganController;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Route;

// Halaman utama - form Buku Tamu (tanpa login, buat tamu scan QR)
Route::get('/', [KunjunganController::class, 'index'])->name('kunjungan.form');
Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');

Route::get('/dashboard', function () {
    $totalKunjungan = Kunjungan::count();
    $kunjunganHariIni = Kunjungan::whereDate('created_at', today())->count();

    return view('dashboard', compact('totalKunjungan', 'kunjunganHariIni'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/daftar-kunjungan', [KunjunganController::class, 'daftar'])->name('kunjungan.daftar');
    Route::get('/export-excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.export.excel');
    Route::get('/export-pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.export.pdf');

    // CRUD admin - sengaja pakai prefix /data-kunjungan (beda dari /kunjungan
    // yang dipakai form publik) supaya tidak bentrok rute-nya
    Route::get('/data-kunjungan/create', [KunjunganController::class, 'create'])->name('kunjungan.create');
    Route::post('/data-kunjungan', [KunjunganController::class, 'storeAdmin'])->name('kunjungan.store.admin');
    Route::get('/data-kunjungan/{kunjungan}/edit', [KunjunganController::class, 'edit'])->name('kunjungan.edit');
    Route::put('/data-kunjungan/{kunjungan}', [KunjunganController::class, 'update'])->name('kunjungan.update');
    Route::delete('/data-kunjungan/{kunjungan}', [KunjunganController::class, 'destroy'])->name('kunjungan.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';