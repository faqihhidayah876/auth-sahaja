<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\SessionsController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OAuth\AccountChooserController;
use App\Http\Controllers\Onboarding\UsernameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('throttle:auth-flow')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/switch', [GoogleController::class, 'switch'])->name('auth.google.switch');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
});

Route::get('/oauth/account-chooser', [AccountChooserController::class, 'show'])
    ->middleware('auth')
    ->name('oauth.chooser');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/onboarding/username', [UsernameController::class, 'show'])->name('onboarding.username');
    Route::post('/onboarding/username', [UsernameController::class, 'store'])->name('onboarding.username.store');
});

Route::middleware(['auth', 'has_username'])->prefix('dashboard')->name('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/sessions', [SessionsController::class, 'index'])->name('.sessions');
    Route::post('/sessions/{id}/revoke', [SessionsController::class, 'revoke'])->name('.sessions.revoke');
    Route::post('/sessions/revoke-all', [SessionsController::class, 'revokeAll'])->name('.sessions.revoke-all');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('.profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('.profile.update');
});
