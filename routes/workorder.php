<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MechanicController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('cek-modul', fn () => 'hezkia-admin-ok')->name('cek-modul');
        Route::get('dashboard', fn () => 'dashboard-admin-placeholder')->name('dashboard');
        Route::resource('mechanics', MechanicController::class);
    });

    Route::middleware('role:admin,mekanik')->prefix('work-orders')->name('work-orders.')->group(function () {
        Route::get('cek-modul', fn () => 'hezkia-wo-ok')->name('cek-modul');
        Route::get('queue', fn () => 'queue-wo-placeholder')->name('queue');
    });

    Route::middleware('role:customer')->prefix('customer-portal')->name('customer-portal.')->group(function () {
        Route::get('home', fn () => 'customer-home-placeholder')->name('home');
    });
});