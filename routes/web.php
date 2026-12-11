<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SupportTicketController;

// ========================================
// PUBLIC PAGES
// ========================================

Route::get('/', function () {
    return view('home.index');
})->name('home');

Route::get('/about', function () {
    return view('about.index');
})->name('about');

// ========================================
// GUIDE CATALOG
// Sementara menggunakan Blade yang tersedia.
// Akan dihubungkan dengan database oleh Dina.
// ========================================

Route::get('/guides', function () {
    return view('guides.index');
})->name('guides.index');

Route::get('/guides/{id}', function ($id) {
    return view('guides.show', [
        'guideId' => $id
    ]);
})->name('guides.show');

// ========================================
// GUEST ROUTES
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])
    ->middleware('throttle:5,1')
    ->name('login.store');

    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->name('register.store');

});

// ========================================
// AUTHENTICATED TRAVELER ROUTES
// ========================================

Route::middleware('auth')->group(function () {

    // ------------------------------------
    // LOGOUT
    // ------------------------------------

    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');


    // ------------------------------------
    // PROFILE
    // ------------------------------------

    Route::get('/profile', [
        ProfileController::class,
        'index'
    ])->name('profile');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::patch('/profile/password', [
        ProfileController::class,
        'updatePassword'
    ])->name('profile.password.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');


    // ------------------------------------
    // NOTIFICATIONS
    // ------------------------------------

    Route::get('/notifications', [
        NotificationController::class,
        'index'
    ])->name('notifications.index');

    Route::patch('/notifications/read-all', [
        NotificationController::class,
        'markAllRead'
    ])->name('notifications.read-all');

    Route::patch('/notifications/{notification}/read', [
        NotificationController::class,
        'markRead'
    ])->name('notifications.read');


    // ------------------------------------
    // SUPPORT TICKETS
    // ------------------------------------

    Route::post('/support-tickets', [
        SupportTicketController::class,
        'store'
    ])->name('support-tickets.store');


    // ------------------------------------
    // BOOKING
    // Sementara menunggu implementasi Azma.
    // ------------------------------------

    Route::get('/bookings', function () {
        return view('bookings.index');
    })->name('bookings.index');

    Route::get('/booking/{id?}', function ($id = null) {
        return view('booking.checkout', [
            'guideId' => $id ?? '1'
        ]);
    })->name('booking.checkout');

});
