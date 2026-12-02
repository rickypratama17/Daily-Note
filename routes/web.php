<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function(){
    Route::get('/', function(){
        return view('loginPage');
    })->name('login');

    Route::post('/login', [AuthController::class,'Login'])->name('login.post');
});

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', function () {
        return view('home');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'Logout'])->name('logout');
});