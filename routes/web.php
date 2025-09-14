<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// --------------------
// หน้าแรก (Public)
// --------------------
Route::get('/', [PostController::class, 'index'])->name('index');
Route::get('/forgot', [PostController::class, 'forgot'])->name('forgot');

// --------------------
// หน้า auth required
// --------------------
Route::middleware('auth')->group(function () {
    Route::get('/admission', [PostController::class, 'admission'])->name('admission');
    Route::get('/system', [PostController::class, 'system'])->name('system');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// --------------------
// Register
// --------------------
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    // Login
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});
