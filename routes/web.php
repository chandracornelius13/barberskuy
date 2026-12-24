<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::get('/booking/slots', [BookingController::class, 'slots'])->name('booking.slots');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-booking', [BookingController::class, 'index'])->name('booking.index');
});

require __DIR__.'/auth.php';
