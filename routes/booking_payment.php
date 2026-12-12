<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Ketersediaan Guide (publik)
|--------------------------------------------------------------------------
*/

Route::get('/guides/{guide}/availability', [BookingController::class, 'calendar'])
    ->name('guides.availability');

Route::get('/booking-api/guides/{guide}/calendar', [BookingController::class, 'calendar'])
    ->name('booking-api.calendar');

Route::get('/booking-api/guides/{guide}/slots', [BookingController::class, 'slots'])
    ->name('booking-api.slots');

/*
|--------------------------------------------------------------------------
| Webhook Pembayaran
|--------------------------------------------------------------------------
*/

Route::post('/webhooks/payment', [PaymentController::class, 'webhook'])
    ->name('payment.webhook');

/*
|--------------------------------------------------------------------------
| Booking dan Pembayaran (wajib login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Halaman booking
    Route::get('/booking/{guide?}', [BookingController::class, 'checkout'])
        ->name('booking.checkout');

    // Riwayat dan detail booking
    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings.index');

    Route::get('/bookings/{code}', [BookingController::class, 'show'])
        ->name('bookings.show');

    // API booking
    Route::post('/booking-api/quote', [BookingController::class, 'quote'])
        ->name('booking-api.quote');

    Route::post('/booking-api/bookings', [BookingController::class, 'store'])
        ->name('booking-api.bookings.store');

    Route::get('/booking-api/bookings/{code}/cancel-preview', [BookingController::class, 'cancelPreview'])
        ->name('booking-api.bookings.cancel-preview');

    Route::post('/booking-api/bookings/{code}/cancel', [BookingController::class, 'cancel'])
        ->name('booking-api.bookings.cancel');

    // API pembayaran
    Route::post('/booking-api/bookings/{code}/payments', [PaymentController::class, 'store'])
        ->name('booking-api.payments.store');

    Route::get('/booking-api/payments/{paymentCode}/status', [PaymentController::class, 'status'])
        ->name('booking-api.payments.status');

    Route::post('/booking-api/payments/{paymentCode}/simulate', [PaymentController::class, 'simulate'])
        ->name('booking-api.payments.simulate');
});
