<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware('guest')->group(function () {
    // Public registration is phone-only. The old email form is retired.
    Route::redirect('register', '/register/phone')
        ->name('register');

    // Students and teachers sign in with a phone number.
    Route::get('login', [\App\Http\Controllers\PhoneAuthController::class, 'showLogin'])
        ->name('login');
    Route::post('login', [\App\Http\Controllers\PhoneAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.phone');

    // Staff / admin email login remains available separately.
    Volt::route('staff/login', 'pages.auth.login')
        ->name('staff.login');

    Volt::route('forgot-password', 'pages.auth.forgot-password')
        ->name('password.request');

    Volt::route('reset-password/{token}', 'pages.auth.reset-password')
        ->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Volt::route('verify-email', 'pages.auth.verify-email')
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Volt::route('confirm-password', 'pages.auth.confirm-password')
        ->name('password.confirm');
});
