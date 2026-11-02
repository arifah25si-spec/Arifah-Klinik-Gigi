<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest Routes (Soal 1)
Route::get('/', [GuestController::class, 'index'])->name('home');

Route::get('/contact', function () {
    return view('guest.contact');
})->name('contact');

// Login (Soal 2)
Route::get('/auth', [AuthController::class, 'index'])->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('login.process');

// Admin
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// CRUD 3 tabel master (tanpa relasi)
Route::resource('pasien', PasienController::class)->except('show');
Route::resource('dokter', DokterController::class)->except('show');
Route::resource('layanan', LayananController::class)->except('show');
Route::resource('user', UserController::class);

// CRUD baru: Kategori Layanan (Eloquent)
Route::resource('kategori-layanan', KategoriLayananController::class)->except('show');

// CRUD baru: Jadwal Praktik (Query Builder)
Route::resource('jadwal', JadwalController::class)->except('show');
