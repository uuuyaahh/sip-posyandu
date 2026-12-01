<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelayananController;
use App\Http\Controllers\LogistikController;
use App\Http\Controllers\SweepingController;
use App\Http\Controllers\LaporanSkdnController;
use App\Http\Controllers\PortalKmsController;

// 1. Dashboard Utama
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// 2. Alur Pelayanan 5 Meja Posyandu
Route::prefix('pelayanan')->name('pelayanan.')->group(function () {
    // Meja 1: Pendaftaran & Kehadiran
    Route::get('/', [PelayananController::class, 'index'])->name('index');
    Route::post('/balita', [PelayananController::class, 'storeBalita'])->name('storeBalita');

    // Meja 2 & 3: Penimbangan, Pengukuran & KMS Digital
    Route::get('/timbang/{balita_id}', [PelayananController::class, 'timbang'])->name('timbang');
    Route::post('/timbang', [PelayananController::class, 'storeTimbang'])->name('storeTimbang');

    // Meja 4: Konseling & Distribusi Logistik Gizi FEFO
    Route::get('/meja4/{penimbangan_id}', [PelayananController::class, 'meja4'])->name('meja4');
    Route::post('/meja4', [PelayananController::class, 'storeMeja4'])->name('storeMeja4');

    // Meja 5: Pelayanan Kesehatan & Imunisasi
    Route::get('/meja5/{balita_id}', [PelayananController::class, 'meja5'])->name('meja5');
    Route::post('/meja5/imunisasi', [PelayananController::class, 'storeImunisasi'])->name('storeImunisasi');
});

// 3. Manajemen Logistik Gizi & Peringatan FEFO
Route::get('/logistik', [LogistikController::class, 'index'])->name('logistik.index');
Route::post('/logistik', [LogistikController::class, 'store'])->name('logistik.store');

// 4. Modul Sweeping (Target Kunjungan Rumah S \ D)
Route::get('/sweeping', [SweepingController::class, 'index'])->name('sweeping.index');

// 5. Laporan Bulanan SKDN Otomatis
Route::get('/laporan/skdn', [LaporanSkdnController::class, 'index'])->name('laporan.skdn');

// 6. Portal Cek KMS Mandiri Orang Tua (Publik tanpa akun)
Route::get('/cek-kms', [PortalKmsController::class, 'index'])->name('portal.index');
Route::post('/cek-kms', [PortalKmsController::class, 'cari'])->name('portal.cari');
