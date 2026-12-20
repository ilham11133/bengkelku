<?php

use Illuminate\Support\Facades\Route;

// Route modul Customer, Kendaraan, & Jenis Jasa Servis
Route::prefix('ilham')->name('ilham.')->group(function () {
    Route::get('/cek-modul', function () {
        return view('ilham.cek-modul');
    })->name('cek');
});
