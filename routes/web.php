<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::get('/', [GuestController::class, 'index'])->name('home');

Route::get('/contact', function () {
    return view('guest.contact');
})->name('contact');

// Login
Route::get('/auth', [AuthController::class, 'index'])->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('login.process');

// Login dengan Google (Harus di luar middleware checkislogin)
Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Register (khusus Pasien)
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

// Lupa Password
Route::get('/lupa-password', [AuthController::class, 'forgotPasswordForm'])->name('password.request');
Route::post('/lupa-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Logout (harus sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('checkislogin')
    ->name('logout');

// Halaman yang wajib login
Route::middleware('checkislogin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Admin
    Route::middleware('checkrole:admin')->group(function () {
        Route::resource('pasien', PasienController::class)->except('show');
        Route::resource('dokter', DokterController::class)->except('show');
        Route::resource('layanan', LayananController::class)->except('show');
        Route::resource('user', UserController::class);
        Route::resource('kategori-layanan', KategoriLayananController::class)->except('show');
        Route::resource('jadwal', JadwalController::class)->except('show');
    });
    // Halaman yang wajib login
    Route::middleware('checkislogin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Profil & foto profil (semua role)
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile/picture', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Khusus Admin
        Route::middleware('checkrole:admin')->group(function () {
            // ... (isi tetap sama)
        });
    });
});
