<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JenisProdukController;
use App\Http\Controllers\ProdukController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // JENIS PRODUK
    Route::resource('jenis-produk', JenisProdukController::class);

    // PRODUK
    Route::resource('produk', ProdukController::class);

    
});

require __DIR__.'/auth.php';