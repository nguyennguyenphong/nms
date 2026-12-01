<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationCategory\TempleNotificationCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-notification-category')->as('temple-notification-category.')->group(function () {
    Route::get('', [TempleNotificationCategoryController::class, 'index'])->name('index');
    Route::get('create', [TempleNotificationCategoryController::class, 'create'])->name('create');
    Route::post('', [TempleNotificationCategoryController::class, 'store'])->name('store');
    Route::get('{code}', [TempleNotificationCategoryController::class, 'detail'])->name('detail');
    Route::put('{code}', [TempleNotificationCategoryController::class, 'update'])->name('update');
    Route::get('{code}/delete', [TempleNotificationCategoryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [TempleNotificationCategoryController::class, 'destroy'])->name('delete');
});
