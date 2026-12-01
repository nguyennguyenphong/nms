<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEventCategory\TempleEventCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-event-category')->as('temple-event-category.')->group(function () {
    Route::get('', [TempleEventCategoryController::class, 'index'])->name('index');
    Route::get('create', [TempleEventCategoryController::class, 'create'])->name('create');
    Route::post('', [TempleEventCategoryController::class, 'store'])->name('store');
    Route::get('{code}', [TempleEventCategoryController::class, 'detail'])->name('detail');
    Route::put('{code}', [TempleEventCategoryController::class, 'update'])->name('update');
    Route::get('{code}/delete', [TempleEventCategoryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [TempleEventCategoryController::class, 'destroy'])->name('delete');
});
