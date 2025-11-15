<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;

// --- Rute Halaman Utama (Landing Page) ---
Route::get('/main', function () {
    return view('landing');
})->name('home');

// --- Rute Otentikasi (Login, Logout, Register, Lupa Password) ---
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute untuk menampilkan formulir registrasi
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
// Rute untuk memproses data registrasi
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

// --- Rute-rute terkait Booking ---
// Rute ini bisa diakses oleh siapa saja yang login (auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
});


// --- Rute-rute terkait Admin ---
// Rute ini hanya bisa diakses oleh pengguna dengan peran 'pengelola'
Route::middleware(['auth', 'role:pengelola'])->group(function () {
    Route::get('/admin/bookings', [BookingController::class, 'index'])->name('admin.bookings');
});

