<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/test', function () {
    return Inertia::render('Test');
});


Route::get('/', [ServiceController::class, 'index'])->name('services.index');


Route::get('/services/{service}/available-slots', [BookingController::class, 'getAvailableSlots'])
    ->name('services.available-slots');


Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');