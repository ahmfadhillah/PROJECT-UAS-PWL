<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    return view('home');
});

// ===== Halaman pengunjung =====
Route::get('/layanan', [ServiceController::class, 'index'])->name('layanan');

Route::post('/booking', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')   // maksimal 10 booking per menit per pengunjung
    ->name('booking.store');

// ===== Admin =====
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('services', AdminServiceController::class)->except(['show']);
});