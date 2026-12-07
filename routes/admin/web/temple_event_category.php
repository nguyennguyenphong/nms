<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEventCategory\TempleEventCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-event-category')->as('temple-event-category.')->group(function () {
    Route::get('', [TempleEventCategoryController::class, 'index'])->name('index');
    Route::get('create', [TempleEventCategoryController::class, 'create'])->name('create');
    Route::post('', [TempleEventCategoryController::class, 'store'])->name('store');
    Route::get('{id}', [TempleEventCategoryController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [TempleEventCategoryController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [TempleEventCategoryController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [TempleEventCategoryController::class, 'destroy'])->whereNumber('id')->name('delete');
});
