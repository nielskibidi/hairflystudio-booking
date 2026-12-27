<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Booking/SelectService');
})->name('home');

Route::prefix('booking')->group(function () {
    Route::get('service', function () {
        return Inertia::render('Booking/SelectService');
    })->name('booking.service');

    Route::get('barber', function () {
        return Inertia::render('Booking/SelectBarber');
    })->name('booking.barber');

    Route::get('datetime', function () {
        return Inertia::render('Booking/SelectDateTime');
    })->name('booking.datetime');

    Route::get('details', function () {
        return Inertia::render('Booking/CustomerDetails');
    })->name('booking.details');

    Route::get('confirmation', function () {
        return Inertia::render('Booking/Confirmation', [
            'booking' => session('booking'),
        ]);
    })->name('booking.confirmation');

    Route::get('slots', [BookingController::class, 'getSlots'])->name('booking.slots');
    Route::get('services', [BookingController::class, 'getServices'])->name('booking.services');
    Route::get('barbers', [BookingController::class, 'getBarbers'])->name('booking.barbers');
});

Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
