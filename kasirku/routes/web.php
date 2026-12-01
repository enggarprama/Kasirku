<?php

use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('produk.index');
});

Route::resource('produk', ProdukController::class);

Route::resource('penjualan', PenjualanController::class)
    ->only(['index', 'create', 'store', 'show']);