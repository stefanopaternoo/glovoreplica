<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/check-username', [AuthController::class, 'checkUsername'])->name('check.username');
Route::get('/check-email', [AuthController::class, 'checkEmail'])->name('check.email');

Route::get('/signup', [AuthController::class, 'showRegistration'])->name('signup');
Route::post('/signup', [AuthController::class, 'register'])->name('signup.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/data', [ProfileController::class, 'data'])->name('profile.data');
    Route::post('/profile/favorites', [ProfileController::class, 'updateFavorite'])->name('profile.favorites');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});
