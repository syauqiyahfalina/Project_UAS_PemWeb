<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PembayaranController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');

Route::get('/paket', [HomeController::class, 'paket'])->name('paket');

Route::get('/fotografer', [HomeController::class, 'fotografer'])->name('fotografer');

Route::get('/masuk', [AuthController::class, 'showLoginForm'])->name('login');

Route::post('/masuk', [AuthController::class, 'login'])->name('login.post');

Route::get('/daftar', [RegisterController::class, 'showRegisterForm'])->name('register');

Route::post('/daftar', [RegisterController::class, 'register'])->name('register.post');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');

    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

    // Halaman pembayaran
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])
        ->name('pembayaran.show');

    // Proses upload bukti pembayaran
    Route::post('/pembayaran/{id}', [PembayaranController::class, 'store'])
        ->name('pembayaran.store');

    Route::get('/riwayat-pembayaran', [PembayaranController::class, 'index'])
        ->name('pembayaran.index');
        
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
});