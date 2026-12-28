<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Account\AccountSecurityController;
use App\Modules\Admin\Presentation\Http\Controllers\Website\Account\AccountSettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('account')->as('account.')->group(function () {
    Route::get('/settings', [AccountSettingsController::class, 'index'])
        ->name('settings');
    Route::put('/settings', [AccountSettingsController::class, 'update'])
        ->middleware('throttle:10,1')
        ->name('settings.update');

    Route::get('/security', [AccountSecurityController::class, 'index'])
        ->name('security');
    Route::put('/security/password', [AccountSecurityController::class, 'updatePassword'])
        ->middleware('throttle:5,1')
        ->name('security.password');
    Route::put('/security/two-factor', [AccountSecurityController::class, 'toggleTwoFactor'])
        ->middleware('throttle:10,1')
        ->name('security.two-factor');
    Route::delete('/security/sessions', [AccountSecurityController::class, 'revokeAllSessions'])
        ->middleware('throttle:10,1')
        ->name('security.sessions.revoke-all');
    Route::delete('/security/sessions/{sessionId}', [AccountSecurityController::class, 'revokeSession'])
        ->middleware('throttle:20,1')
        ->where('sessionId', '[A-Za-z0-9_-]+')
        ->name('security.sessions.revoke');
});
