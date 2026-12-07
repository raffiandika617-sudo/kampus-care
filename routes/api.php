<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\GedungController;
use App\Http\Controllers\Api\LaporanController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::get('gedung', [GedungController::class, 'index']);
Route::get('fasilitas', [GedungController::class, 'fasilitas']);
Route::get('laporan', [LaporanController::class, 'index']);
Route::get('laporan/{laporan}', [LaporanController::class, 'show']);
Route::get('dashboard', DashboardController::class);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('laporan', [LaporanController::class, 'store']);
    Route::patch('laporan/{laporan}/status', [LaporanController::class, 'updateStatus']);
});
