<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationLog\TempleNotificationLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-notification-log')->as('temple-notification-log.')->group(function () {
    Route::get('', [TempleNotificationLogController::class, 'index'])->name('index');
    Route::get('{id}', [TempleNotificationLogController::class, 'detail'])->name('detail');
    Route::get('{id}/delete', [TempleNotificationLogController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{id}', [TempleNotificationLogController::class, 'destroy'])->name('delete');
});
