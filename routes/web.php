<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Semua route yang butuh login (auth) dikelompokkan di sini
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Halaman Utama Dashboard (Sekarang diarahkan ke Controller dengan benar)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Halaman Jelajah Lapangan
    Route::get('/explore', [DashboardController::class, 'explore'])->name('explore');
    Route::get('/booking/{id}', [DashboardController::class, 'createBooking'])->name('booking.create');
    Route::post('/booking/{id}', [DashboardController::class, 'storeBooking'])->name('booking.store');
    Route::post('/booking/{id}/confirm', [DashboardController::class, 'confirmPayment'])->name('booking.confirm');
    Route::get('/booking/{id}/print', [DashboardController::class, 'printTicket'])->name('booking.print');
    
    // Fitur Profile bawaan Laravel Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';