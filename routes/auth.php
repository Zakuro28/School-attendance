<?php

// ─── routes/auth.php ─────────────────────────────────────────────────────────
// Authentication routes provided by Laravel Breeze.
//
// REMOVED: /register routes — accounts are created by the Admin only.
// KEPT:    /login, /logout, /forgot-password, /reset-password
// ─────────────────────────────────────────────────────────────────────────────

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use Illuminate\Support\Facades\Route;

// Guest-only routes (only accessible when NOT logged in)
Route::middleware('guest')->group(function () {

    // Login form
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Forgot / reset password
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// Authenticated-only routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
