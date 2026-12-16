<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->as('auth.')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost'])->middleware('throttle:5,1')->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:admin')->name('logout');

    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgotPassword');
    Route::post('/forgot-password', [AuthController::class, 'forgotPasswordPost'])->middleware('throttle:3,1')->name('forgotPassword.post');

    Route::get('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verifyOtp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtpPost'])->middleware('throttle:5,1')->name('verifyOtp.post');

    Route::get('/confirm-password', [AuthController::class, 'confirmPassword'])->name('confirmPassword');
    Route::post('/confirm-password', [AuthController::class, 'confirmPasswordPost'])->middleware('throttle:5,1')->name('confirmPassword.post');

    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->middleware('throttle:5,1')->name('resendOtp');

    Route::get('/two-factor-challenge', [AuthController::class, 'twoFactorChallenge'])->name('twoFactorChallenge');
    Route::post('/two-factor-challenge', [AuthController::class, 'twoFactorChallengePost'])->middleware('throttle:5,1')->name('twoFactorChallenge.post');
    Route::post('/two-factor-resend', [AuthController::class, 'twoFactorResend'])->middleware('throttle:5,1')->name('twoFactorChallenge.resend');
});
