<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return redirect('/produk');
});

// Pastikan route resource tetap ada
Route::resource('produk', ProdukController::class);
// Route user juga tetap
Route::resource('user', UserController::class);
