<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaundryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Sistem Informasi Geografis Persebaran Laundry di Padang Bulan Medan
| dengan fitur rekomendasi laundry terdekat dari lokasi pengguna.
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', [LaundryController::class, 'index']);

// Halaman daftar laundry (opsional)
Route::get('/laundries', [LaundryController::class, 'index'])
    ->name('laundries.index');