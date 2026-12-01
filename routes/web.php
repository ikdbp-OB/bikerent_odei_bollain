<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BikeController;
use App\Http\COntrollers\BookingController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [BikeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/bikes/{bike}', [BikeController::class, 'show'])->name('bikes.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/bikes/{bike}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/my-bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/my-bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/panel', [PanelController::class, 'index'])->name('edad.index');
    Route::get('/configuracion', [PanelController::class, 'config'])->name('edad.config');
});

Route::get('/contenido-exclusivo', function () {
    return 'Bienvenido';
})->middleware('edad.minima');

require __DIR__.'/auth.php';
