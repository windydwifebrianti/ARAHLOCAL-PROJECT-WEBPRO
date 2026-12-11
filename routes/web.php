
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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
// Akan dikembangkan oleh Dina.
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
// AUTHENTICATION - GUEST ONLY
// ========================================

Route::middleware('guest')->group(function () {

    // Halaman login.
    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    // Proses login.
    Route::post('/login', [
        AuthController::class,
        'login'
    ])
    ->middleware('throttle:5,1')
    ->name('login.store');

    // Halaman registrasi.
    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    // Proses registrasi.
    Route::post('/register', [
        AuthController::class,
        'register'
    ])->name('register.store');

});

// ========================================
// AUTHENTICATED TRAVELER
// ========================================

Route::middleware('auth')->group(function () {

    // Logout.
    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');

    // Profil Traveler.
    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile');

    // Riwayat booking.
    Route::get('/bookings', function () {
        return view('bookings.index');
    })->name('bookings.index');

    // Checkout.
    // Akan dikembangkan lebih lanjut oleh Azma.
    Route::get('/booking/{id?}', function ($id = null) {
        return view('booking.checkout', [
            'guideId' => $id ?? '1'
        ]);
    })->name('booking.checkout');

});
