<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'index'])
        ->name('login');

    Route::post('/post-login', [AuthController::class, 'postLogin'])
        ->name('login.post');

    // Register
    Route::get('/registration', [AuthController::class, 'registration'])
        ->name('register');

    Route::post('/post-registration', [AuthController::class, 'postRegistration'])
        ->name('register.post');

});

// Route yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});