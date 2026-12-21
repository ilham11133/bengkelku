<?php

use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::get('work-orders/export', [WorkOrderController::class, 'export'])
    ->name('work-orders.export');

Route::resource('work-orders', WorkOrderController::class);

Route::post('work-orders/{workOrder}/items', [WorkOrderController::class, 'storeItem'])
    ->name('work-orders.items.store');
Route::delete('work-orders/{workOrder}/items/{item}', [WorkOrderController::class, 'destroyItem'])
    ->name('work-orders.items.destroy');