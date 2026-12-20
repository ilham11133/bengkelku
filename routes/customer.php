<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;

Route::resource('customers', CustomerController::class);
Route::resource('vehicles', VehicleController::class);
