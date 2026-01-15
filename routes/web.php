<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/auth');
});

// Auth Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/auth', function () {
        return view('auth');
    })->name('auth');
});

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');

// Protected Routes (Auth required)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Database User
    Route::get('/users', function () {
        return view('databaseuser');
    })->name('users');

    Route::get('/users/update', function () {
        return view('users.update');
    })->name('users.update');

    Route::get('/users/reset-password', function () {
        return view('users.reset-password');
    })->name('users.reset-password');

    // Jurnal Tidur
    Route::get('/jurnal', function () {
        return view('jurnal');
    })->name('jurnal');

    // Insomnia Alert Dashboard
    Route::get('/insomnia', function () {
        return view('insomnia');
    })->name('insomnia');
});
