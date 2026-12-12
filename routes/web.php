<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuideController;

// Public pages
Route::get('/', fn() => view('home.index'))->name('home');
Route::get('/about', fn() => view('about.index'))->name('about');

Route::get('/guides', [GuideController::class, 'index'])
    ->name('guides.index');

Route::get('/guides/{id}', [GuideController::class, 'show'])
    ->name('guides.show');

// Guest only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Authenticated users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/profile', fn() => view('profile.index'))
        ->name('profile');

    Route::get('/bookings', fn() => view('bookings.index'))
        ->name('bookings.index');

    Route::get('/booking/{id?}', function ($id = null) {
        return view('booking.checkout', [
            'guideId' => $id ?? '1'
        ]);
    })->name('booking.checkout');
});

// Guide
Route::middleware(['auth', 'role:guide'])->prefix('guide')->group(function () {
    Route::get('/dashboard', fn() => view('guide.dashboard'))
        ->name('guide.dashboard');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))
        ->name('admin.dashboard');
});
