<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceHistoryController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    $role = Auth::user()?->role;

    if (in_array($role, ['admin', 'mekanik'], true)) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('service-history.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Riwayat Servis
    Route::get('/service-history', [ServiceHistoryController::class, 'index'])->name('service-history.index');
    Route::get('/service-history/{vehicle}', [ServiceHistoryController::class, 'show'])->name('service-history.show');
});

Route::middleware(['auth', 'role:admin,mekanik'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

require __DIR__ . '/customer.php';
require __DIR__ . '/inventory.php';
require __DIR__ . '/work-order.php';
