<?php

use App\Http\Controllers\Kapster\AntreanController;
use App\Http\Controllers\Kasir\KunjunganController;
use App\Http\Controllers\Pemilik\AkunController;
use App\Http\Controllers\Pemilik\KapsterController;
use App\Http\Controllers\Pemilik\LayananController;
use App\Http\Controllers\Pemilik\RekapController;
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
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap');

    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
    Route::post('/layanan', [LayananController::class, 'store'])->name('layanan.store');
    Route::put('/layanan/{layanan}', [LayananController::class, 'update'])->name('layanan.update');
    Route::patch('/layanan/{layanan}/toggle', [LayananController::class, 'toggle'])->name('layanan.toggle');

    Route::get('/kapster', [KapsterController::class, 'index'])->name('kapster');
    Route::post('/kapster', [KapsterController::class, 'store'])->name('kapster.store');
    Route::put('/kapster/{kapster}', [KapsterController::class, 'update'])->name('kapster.update');
    Route::patch('/kapster/{kapster}/toggle', [KapsterController::class, 'toggle'])->name('kapster.toggle');

    Route::get('/akun', [AkunController::class, 'index'])->name('akun');
    Route::post('/akun', [AkunController::class, 'store'])->name('akun.store');
    Route::patch('/akun/{pengguna}/reset', [AkunController::class, 'resetPassword'])->name('akun.reset');

    Route::get('/rekap/export', [RekapController::class, 'exportCsv'])->name('rekap.export');
});

// ========================
// KASIR
// ========================
Route::middleware(['auth', 'role:Kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/jadwal', [KunjunganController::class, 'index'])->name('jadwal');
    Route::get('/kunjungan/baru', [KunjunganController::class, 'create'])->name('kunjungan.baru');
    Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
    Route::get('/kunjungan/{kunjungan}', [KunjunganController::class, 'show'])->name('kunjungan.detail');
    Route::post('/kunjungan/{kunjungan}/item', [KunjunganController::class, 'tambahItem'])->name('kunjungan.item.store');
    Route::patch('/item/{detail}/status', [KunjunganController::class, 'updateStatusItem'])->name('item.status');
    Route::post('/kunjungan/{kunjungan}/bayar', [KunjunganController::class, 'bayar'])->name('kunjungan.bayar');
    Route::get('/kunjungan/{kunjungan}/nota', [KunjunganController::class, 'nota'])->name('kunjungan.nota');
    Route::patch('/kunjungan/{kunjungan}/batal', [KunjunganController::class, 'batal'])->name('kunjungan.batal');
});

// ========================
// KAPSTER
// ========================
Route::middleware(['auth', 'role:Kapster'])->prefix('kapster')->name('kapster.')->group(function () {
    Route::get('/antrean', [AntreanController::class, 'index'])->name('antrean');
    Route::patch('/item/{detail}/status', [AntreanController::class, 'updateStatus'])->name('item.status');
    Route::post('/kunjungan/{kunjungan}/item', [AntreanController::class, 'tambahItem'])->name('kunjungan.item.store');

    Route::get('/riwayat', [AntreanController::class, 'riwayat'])->name('riwayat');
    Route::get('/akun', [AntreanController::class, 'akun'])->name('akun');
    Route::patch('/akun/password', [AntreanController::class, 'updatePassword'])->name('akun.password');
});
require __DIR__.'/auth.php';
