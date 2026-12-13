<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SupportTicketController;

// Halaman publik
Route::get('/', fn() => view('home.index'))->name('home');
Route::get('/about', fn() => view('about.index'))->name('about');

// Katalog guide (dari database)
Route::get('/guides', [GuideController::class, 'index'])->name('guides.index');
Route::get('/guides/{id}', [GuideController::class, 'show'])
    ->whereNumber('id')
    ->name('guides.show');

// Khusus tamu
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Traveler yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Laporan bantuan
    Route::post('/support-tickets', [SupportTicketController::class, 'store'])->name('support-tickets.store');

    // Favorit
    Route::post('/guides/{id}/favorite', [FavoriteController::class, 'store'])->whereNumber('id')->name('favorites.store');
    Route::delete('/guides/{id}/favorite', [FavoriteController::class, 'destroy'])->whereNumber('id')->name('favorites.destroy');

    // Ulasan
    Route::post('/bookings/{bookingId}/review', [ReviewController::class, 'store'])->whereNumber('bookingId')->name('reviews.store');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->whereNumber('id')->name('reviews.destroy');
});

// Booking, ketersediaan, dan pembayaran
require __DIR__ . '/booking_payment.php';
