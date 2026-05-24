<?php

use App\Http\Controllers\KudaController;
use Illuminate\Support\Facades\Route;

// Sekarang halaman utama (/) akan langsung menampilkan daftar kuda
Route::get('/', [KudaController::class, 'index']);

// Halaman /kuda juga tetap bisa diakses
Route::get('/kuda', [KudaController::class, 'index']);

Route::get('/', function () {
    return "Server API Penjualan Kuda Berjalan Normal!";
});