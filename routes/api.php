<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KudaController;
use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\StatistikController;
use App\Http\Controllers\Api\AuthController;

// Endpoint Login (Bebas diakses tanpa token)
Route::post('login', [AuthController::class, 'login']);

// Endpoint yang DIKUNCI (Wajib bawa token dari hasil login)
Route::middleware('auth:sanctum')->group(function () {
    
    // 5 Endpoint Master Kuda
    Route::apiResource('kuda', KudaController::class);

    // 5 Endpoint Master Pelanggan
    Route::apiResource('pelanggan', PelangganController::class);

    // 4 Endpoint Transaksi
    Route::apiResource('transaksi', TransaksiController::class)->except(['update']); 

    // 2 Endpoint Statistik
    Route::get('statistik/pendapatan', [StatistikController::class, 'pendapatan']);
    Route::get('statistik/top-pelanggan', [StatistikController::class, 'topPelanggan']);
    
});