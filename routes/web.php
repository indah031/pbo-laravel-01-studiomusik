<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung diarahkan ke daftar Booking Studio
Route::get('/', function () {
    return redirect()->route('bookings.index');
});

// Melindungi seluruh fitur CRUD agar hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {
    // Menangani redirect bawaan Laravel Breeze setelah login/register
    Route::get('/dashboard', function () {
        return redirect()->route('bookings.index');
    })->name('dashboard');

    Route::resource('studios', StudioController::class);
    Route::resource('equipments', EquipmentController::class);
    Route::resource('bookings', BookingController::class);
});

// Memuat rute autentikasi bawaan Laravel Breeze (login, register, logout)
require __DIR__.'/auth.php';