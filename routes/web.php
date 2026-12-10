<?php

/**
 * Referensi Routing Frontend Laravel untuk ARAHLOCAL (Frontend Only).
 * Tidak menggunakan Controller bisnis, Model, atau Database.
 * Dapat langsung digunakan saat tim backend mengintegrasikan view ke project Laravel penuh.
 */ 

/*
use Illuminate\Support\Facades\Route;

Route::view('/', 'home.index', ['activeNav' => 'home'])->name('home');
Route::view('/guides', 'guides.index', ['activeNav' => 'guides'])->name('guides.index');
Route::get('/guides/{id}', fn (string $id) => view('guides.show', ['activeNav' => 'guides', 'guideId' => $id]))->name('guides.show');
Route::view('/about', 'about.index', ['activeNav' => 'about'])->name('about');

Route::view('/login', 'auth.login', ['activeNav' => 'login'])->name('login');
Route::view('/register', 'auth.register', ['activeNav' => 'register'])->name('register');

Route::view('/profile', 'profile.index', ['activeNav' => 'profile'])->name('profile');
Route::view('/bookings', 'bookings.index', ['activeNav' => 'bookings'])->name('bookings.index');
Route::get('/booking/{id}', fn (string $id) => view('booking.checkout', ['activeNav' => 'bookings', 'guideId' => $id]))->name('booking.checkout');

Route::view('/guide/dashboard', 'guide.dashboard', ['activeNav' => 'guide-dashboard'])->name('guide.dashboard');
Route::view('/admin/dashboard', 'admin.dashboard', ['activeNav' => 'admin-dashboard'])->name('admin.dashboard');
*/
