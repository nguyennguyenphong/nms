<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNewsCategory\TempleNewsCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-news-category')->as('temple-news-category.')->group(function () {
    Route::get('', [TempleNewsCategoryController::class, 'index'])->name('index');
    Route::get('create', [TempleNewsCategoryController::class, 'create'])->name('create');
    Route::post('', [TempleNewsCategoryController::class, 'store'])->name('store');
    Route::get('{id}', [TempleNewsCategoryController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [TempleNewsCategoryController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [TempleNewsCategoryController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [TempleNewsCategoryController::class, 'destroy'])->whereNumber('id')->name('delete');
});
