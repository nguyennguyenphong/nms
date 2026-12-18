<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\SecurityLog\SecurityLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('security-log')->as('security-log.')->group(function () {
    Route::get('', [SecurityLogController::class, 'index'])
        ->middleware('permission:security_logs.read')
        ->name('index');
    Route::get('/{id}', [SecurityLogController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:security_logs.read')
        ->name('show');
});
