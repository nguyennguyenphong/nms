<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\ActivityLog\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('activity-log')->as('activity-log.')->group(function () {
    Route::get('', [ActivityLogController::class, 'index'])
        ->middleware('permission:activity_logs.read')
        ->name('index');
    Route::get('/{id}', [ActivityLogController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:activity_logs.read')
        ->name('show');
});
