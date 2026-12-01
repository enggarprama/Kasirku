<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProdukController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Sudah login (admin dan kasir)
Route::middleware('auth')->group(function () {
    Route::get('/', [KasirController::class, 'index'])->name('kasir');
    Route::post('/kasir/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');

    Route::resource('produk', ProdukController::class)->except('show');

    Route::get('/nota/{penjualan}', [LaporanController::class, 'show'])->name('nota.show');

    // Khusus admin: laporan + grafik
    Route::middleware(AdminOnly::class)->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan/hapus-transaksi', [PengaturanController::class, 'hapusTransaksi'])->name('pengaturan.hapus');
        Route::post('/pengaturan/data-contoh', [PengaturanController::class, 'dataContoh'])->name('pengaturan.contoh');
        Route::post('/pengaturan/reset-produk', [PengaturanController::class, 'resetProduk'])->name('pengaturan.reset');
    });
});
