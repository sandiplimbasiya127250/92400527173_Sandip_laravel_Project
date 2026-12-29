<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserBookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// User Side (Book event, check/view, update, delete booking)
Route::get('/', [UserBookingController::class, 'index'])->name('user.index');
Route::post('/book', [UserBookingController::class, 'store'])->name('user.bookings.store');
Route::get('/booking/{booking}', [UserBookingController::class, 'show'])->name('user.bookings.show');
Route::get('/booking/{booking}/edit', [UserBookingController::class, 'edit'])->name('user.bookings.edit');
Route::put('/booking/{booking}', [UserBookingController::class, 'update'])->name('user.bookings.update');
Route::delete('/booking/{booking}', [UserBookingController::class, 'destroy'])->name('user.bookings.destroy');

// Admin Side (Manage all bookings, filter by event date & status)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.bookings.index'))->name('dashboard');
    Route::resource('bookings', BookingController::class);
    Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus'])
        ->name('bookings.status');
});
