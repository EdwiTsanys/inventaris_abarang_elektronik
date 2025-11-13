<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;

// Redirect root ke login jika belum login, atau ke barang jika sudah login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('barang.index');
    }
    return redirect()->route('login');
});

// Routes untuk autentikasi (tidak perlu login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Routes yang memerlukan autentikasi
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('barang', BarangController::class);
});
