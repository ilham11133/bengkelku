<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__ . '/customer.php';
require __DIR__ . '/inventory.php';
require __DIR__ . '/work-order.php';