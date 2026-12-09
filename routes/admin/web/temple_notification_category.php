<?php

declare(strict_types=1);

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationCategory\TempleNotificationCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-notification-category')->as('temple-notification-category.')->group(function () {
    Route::get('', [TempleNotificationCategoryController::class, 'index'])->name('index');
    Route::get('create', [TempleNotificationCategoryController::class, 'create'])->name('create');
    Route::post('', [TempleNotificationCategoryController::class, 'store'])->name('store');
    Route::get('{id}', [TempleNotificationCategoryController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [TempleNotificationCategoryController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [TempleNotificationCategoryController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [TempleNotificationCategoryController::class, 'destroy'])->whereNumber('id')->name('delete');
});
