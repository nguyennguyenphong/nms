<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\UserSessions\UserSessionsController;
use Illuminate\Support\Facades\Route;

Route::prefix('user-sessions')->as('user-sessions.')->group(function () {
    Route::get('', [UserSessionsController::class, 'index'])
        ->middleware('permission:user_sessions.read')
        ->name('index');
    Route::get('/{id}', [UserSessionsController::class, 'show'])
        ->middleware('permission:user_sessions.read')
        ->name('show');
    Route::post('/{id}/revoke', [UserSessionsController::class, 'revoke'])
        ->middleware('permission:user_sessions.update')
        ->name('revoke');
    Route::post('/users/{userId}/revoke-all', [UserSessionsController::class, 'revokeAllForUser'])
        ->whereNumber('userId')
        ->middleware('permission:user_sessions.update')
        ->name('revokeAllForUser');
    Route::delete('/{id}', [UserSessionsController::class, 'destroy'])
        ->middleware('permission:user_sessions.delete')
        ->name('destroy');
});
