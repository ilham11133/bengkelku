<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ServiceTypeController;

Route::resource('customers', CustomerController::class);
Route::resource('vehicles', VehicleController::class);
Route::resource('service-types', ServiceTypeController::class);
