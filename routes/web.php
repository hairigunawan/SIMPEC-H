<?php

use App\Http\Controllers\FarmerAuthController;
use App\Http\Controllers\FarmerDashboardController;
use App\Http\Controllers\FarmerRegistrationController;
use App\Http\Controllers\FonnteWebhookController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::post('/webhooks/whatsapp/fonnte/{secret}', [FonnteWebhookController::class, 'receive'])
    ->name('fonnte.webhook.receive');

Route::middleware('guest')->group(function () {
    Route::get('/login', [FarmerAuthController::class, 'create'])->name('login');
    Route::post('/login', [FarmerAuthController::class, 'store'])->name('login.store');
    Route::get('/daftar', [FarmerRegistrationController::class, 'create'])->name('register');
    Route::post('/daftar', [FarmerRegistrationController::class, 'store'])
        ->middleware('throttle:farmer-registration')
        ->name('register.store');
    Route::get('/daftar/verifikasi', [FarmerRegistrationController::class, 'showOtp'])->name('register.otp');
    Route::post('/daftar/verifikasi', [FarmerRegistrationController::class, 'verify'])
        ->middleware('throttle:farmer-otp-verify')
        ->name('register.verify');
    Route::post('/daftar/kirim-ulang', [FarmerRegistrationController::class, 'resend'])
        ->middleware('throttle:farmer-otp-resend')
        ->name('register.resend');
});

Route::post('/logout', [FarmerAuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', [FarmerDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');
