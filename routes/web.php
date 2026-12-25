<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceHistoryController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('customers.index') // ganti ke route('dashboard') jika nanti sudah ada
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Riwayat Servis
    Route::get('/service-history', [ServiceHistoryController::class, 'index'])->name('service-history.index');
    Route::get('/service-history/{id}', [ServiceHistoryController::class, 'show'])->name('service-history.show');
});

require __DIR__ . '/customer.php';
require __DIR__ . '/work-order.php';
