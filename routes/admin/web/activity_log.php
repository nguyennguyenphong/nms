<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\ActivityLog\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('activity-log')->as('activity-log.')->group(function () {
    Route::get('', [ActivityLogController::class, 'index'])->name('index');
    Route::post('', [ActivityLogController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ActivityLogController::class, 'show'])->name('show');
    Route::put('/update/{id}', [ActivityLogController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ActivityLogController::class, 'destroy'])->name('delete');
});
