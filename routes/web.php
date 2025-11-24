<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('tugas')->group(function () {
    Route::get('/transaksi/search', [App\Http\Controllers\TransaksiController::class, 'search'])->name('transaksi.search');
    Route::resource('kategori', App\Http\Controllers\KategoriController::class);
    Route::resource('barang', App\Http\Controllers\BarangController::class);
    Route::resource('supplier', App\Http\Controllers\SupplierController::class);
    Route::resource('transaksi', App\Http\Controllers\TransaksiController::class);
})->middleware('auth');