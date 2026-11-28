<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Menampilkan halaman landing sebagai halaman utama aplikasi.
Route::get('/', fn () => Inertia::render('Landing/Index'))->name('home');

// Kelompok rute khusus tamu: hanya dapat diakses sebelum pengguna login.
Route::middleware('guest')->group(function () {
    // Menampilkan dan memproses form login serta membatasi percobaan login.
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    // Menampilkan dan memproses pendaftaran akun baru.
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    // Menangani permintaan dan reset kata sandi.
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// Kelompok rute khusus pengguna yang sudah login.
Route::middleware('auth')->group(function () {
    // Mengakhiri sesi login pengguna.
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    // Meminta konfirmasi kata sandi sebelum akses sensitif.
    Route::get('/confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('/confirm-password', [ConfirmablePasswordController::class, 'store']);
    // Memproses perubahan kata sandi.
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    
    // Menampilkan dan memperbarui atau menghapus profil pengguna.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Menampilkan dashboard dan menyediakan seluruh operasi CRUD post kecuali detail.
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('posts', PostController::class)->except('show');

    // Menampilkan halaman kontak khusus pengguna login.
    Route::get('/kontak', function () {
        return Inertia::render('Kontak');
    })->name('kontak');
});