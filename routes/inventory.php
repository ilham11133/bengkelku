@'
<?php

use App\Http\Controllers\Inventory\SparepartController;
use App\Http\Controllers\Inventory\SupplierController;
use Illuminate\Support\Facades\Route;

Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::resource('suppliers', SupplierController::class);
    Route::resource('spareparts', SparepartController::class);
});
