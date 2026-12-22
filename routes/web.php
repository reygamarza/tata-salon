<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $pengguna = Auth::user();
    return match ($pengguna->role) {
        'Pemilik' => redirect()->route('pemilik.rekap'),
        'Kasir'   => redirect()->route('kasir.jadwal'),
        'Kapster' => redirect()->route('kapster.antrean'),
        default   => redirect()->route('login'),
    };
});

// ========================
// PEMILIK
// ========================
Route::middleware(['auth', 'role:Pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/rekap', fn () => view('pemilik.rekap'))->name('rekap');
    Route::get('/layanan', fn () => view('pemilik.layanan'))->name('layanan');
    Route::get('/kapster', fn () => view('pemilik.kapster'))->name('kapster');
});

// ========================
// KASIR
// ========================
Route::middleware(['auth', 'role:Kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/jadwal', fn () => view('kasir.jadwal'))->name('jadwal');
    Route::get('/kunjungan/baru', fn () => view('kasir.kunjungan-baru'))->name('kunjungan.baru');
    Route::get('/kunjungan/{kunjungan}', fn () => view('kasir.detail'))->name('kunjungan.detail');
});

// ========================
// KAPSTER
// ========================
Route::middleware(['auth', 'role:Kapster'])->prefix('kapster')->name('kapster.')->group(function () {
    Route::get('/antrean', fn () => view('kapster.antrean'))->name('antrean');
});

require __DIR__.'/auth.php';
