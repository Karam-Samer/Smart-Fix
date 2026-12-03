<?php

use App\Http\Controllers\web\auth\LoginController;
use App\Http\Controllers\web\auth\RegisterController;
use App\Http\Controllers\web\DashboardController;
use App\Http\Controllers\web\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('auth')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'index'])->name('login');
        Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/register', [RegisterController::class, 'index'])->name('register');
        Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
        Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

    });
});

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/toggleBanned', [DashboardController::class, 'toggleBanned'])->name('toggleBanned');
    Route::post('/toggleFixerApproval', [DashboardController::class, 'toggleFixerApproval'])->name('toggleFixerApproval');
});
