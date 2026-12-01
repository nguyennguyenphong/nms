<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNewsCategory\TempleNewsCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-news-category')->as('temple-news-category.')->group(function () {
    Route::get('', [TempleNewsCategoryController::class, 'index'])->name('index');
    Route::get('create', [TempleNewsCategoryController::class, 'create'])->name('create');
    Route::post('', [TempleNewsCategoryController::class, 'store'])->name('store');
    Route::get('{id}', [TempleNewsCategoryController::class, 'detail'])->name('detail');
    Route::put('{id}', [TempleNewsCategoryController::class, 'update'])->name('update');
    Route::get('{id}/delete', [TempleNewsCategoryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{id}', [TempleNewsCategoryController::class, 'destroy'])->name('delete');
});
