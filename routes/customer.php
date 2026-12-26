<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('customers', CustomerController::class);
    Route::resource('vehicles', VehicleController::class);
    Route::resource('service-types', ServiceTypeController::class);
});
