<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('loginPage');
    })->name('login');
    Route::get('/register', function () {
        return view('registerPage');
    })->name('register');

    Route::post('/login', [AuthController::class, 'Login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'Register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('home');
    })->name('dashboard');
    Route::get('/daily-note', function () {
        return view('inputActivity');
    })->name('daily-note');

    Route::post('/logout', [AuthController::class, 'Logout'])->name('logout');
});
