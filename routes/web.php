<?php

use App\Http\Controllers\BoardingHouseController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/recommended/show-all', [BoardingHouseController::class, 'showAll'])->name(
    'boarding-house.show-all',
);
Route::get('/city/show-all', [CityController::class, 'showAll'])->name('city.show-all');

Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/city/{slug}', [CityController::class, 'show'])->name('city.show');

Route::get('/kost/{slug}', [BoardingHouseController::class, 'show'])->name('kos.show');
Route::get('/kost/{slug}/rooms', [BoardingHouseController::class, 'rooms'])->name('kos.rooms');

Route::get('/kost/booking/{slug}', [BookingController::class, 'booking'])->name('booking');
Route::get('/kost/booking/{slug}/information', [BookingController::class, 'information'])->name(
    'booking.information',
);
Route::post('/kost/booking/{slug}/information/save', [
    BookingController::class,
    'saveInformation',
])->name('booking.information.save');

Route::get('/kost/booking/{slug}/checkout', [BookingController::class, 'checkout'])->name(
    'booking.checkout',
);
Route::get('/kost/booking/{slug}/checkout', [BookingController::class, 'checkout'])->name(
    'booking.checkout',
);
Route::post('/kost/booking/{slug}/payment', [BookingController::class, 'payment'])->name(
    'booking.payment',
);

Route::get('/find-kost', [BoardingHouseController::class, 'find'])->name('find-kos');
Route::get('/find-results', [BoardingHouseController::class, 'findResults'])->name(
    'find-kos.results',
);

Route::get('/check-booking', [BookingController::class, 'check'])->name('check-booking');
