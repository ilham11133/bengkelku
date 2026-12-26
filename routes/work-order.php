<?php

use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::middleware('role:admin,mekanik')->group(function () {
        Route::get('work-orders/export', [WorkOrderController::class, 'export'])
            ->name('work-orders.export');

        Route::get('work-orders/queue', [WorkOrderController::class, 'queue'])
            ->name('work-orders.queue');

        Route::patch('work-orders/{workOrder}/status', [WorkOrderController::class, 'updateStatus'])
            ->name('work-orders.status.update');

        Route::post('work-orders/{workOrder}/items', [WorkOrderController::class, 'storeItem'])
            ->name('work-orders.items.store');

        Route::delete('work-orders/{workOrder}/items/{item}', [WorkOrderController::class, 'destroyItem'])
            ->name('work-orders.items.destroy');
    });

    Route::resource('work-orders', WorkOrderController::class);
});
