<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;

// --- Rute Halaman Utama (Landing Page) ---
Route::get('/main', function () {
    return view('landing');
})->name('home');

Route::get('/', function () {
    return redirect('/main');
});

// --- Rute Otentikasi (Login, Logout, Register, Lupa Password) ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

// --- Rute-rute terkait Booking ---
Route::middleware(['auth'])->group(function () {
    Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/success/{id}', [BookingController::class, 'success'])->name('booking.success');
});