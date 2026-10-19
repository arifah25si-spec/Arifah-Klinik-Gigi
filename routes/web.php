<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PasienController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('guest.index');
})->name('home');

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

// CRUD 3 tabel master (tanpa relasi)
Route::resource('pasien', PasienController::class)->except('show');
Route::resource('dokter', DokterController::class)->except('show');
Route::resource('layanan', LayananController::class)->except('show');
Route::resource('user', UserController::class);
