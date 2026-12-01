<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationTemplate\TempleNotificationTemplateController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-notification-template')->as('temple-notification-template.')->group(function () {
    Route::get('', [TempleNotificationTemplateController::class, 'index'])->name('index');
    Route::get('create', [TempleNotificationTemplateController::class, 'create'])->name('create');
    Route::post('', [TempleNotificationTemplateController::class, 'store'])->name('store');
    Route::get('{code}', [TempleNotificationTemplateController::class, 'detail'])->name('detail');
    Route::put('{code}', [TempleNotificationTemplateController::class, 'update'])->name('update');
    Route::get('{code}/delete', [TempleNotificationTemplateController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [TempleNotificationTemplateController::class, 'destroy'])->name('delete');
});
