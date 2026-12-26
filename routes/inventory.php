<?php

use App\Http\Controllers\Inventory\PartPurchaseController;
use App\Http\Controllers\Inventory\SparepartController;
use App\Http\Controllers\Inventory\SupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('inventory')
    ->name('inventory.')
    ->group(function () {
        Route::resource('suppliers', SupplierController::class);

        Route::get('spareparts/export', [SparepartController::class, 'export'])
            ->name('spareparts.export');
        Route::resource('spareparts', SparepartController::class);

        Route::resource('purchases', PartPurchaseController::class)
            ->only(['index', 'create', 'store', 'show']);
    });
