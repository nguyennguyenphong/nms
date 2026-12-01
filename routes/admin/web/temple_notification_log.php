<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationLog\TempleNotificationLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-notification-log')->as('temple-notification-log.')->group(function () {
    Route::get('', [TempleNotificationLogController::class, 'index'])->name('list');
    Route::post('', [TempleNotificationLogController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [TempleNotificationLogController::class, 'show'])->name('show');
    Route::put('/update/{code}', [TempleNotificationLogController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [TempleNotificationLogController::class, 'destroy'])->name('delete');
});
