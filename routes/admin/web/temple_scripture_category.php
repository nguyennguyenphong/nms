<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleScriptureCategory\TempleScriptureCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-scripture-category')->as('temple-scripture-category.')->group(function () {
    Route::get('', [TempleScriptureCategoryController::class, 'index'])->name('index');
    Route::get('create', [TempleScriptureCategoryController::class, 'create'])->name('create');
    Route::post('', [TempleScriptureCategoryController::class, 'store'])->name('store');
    Route::get('{id}', [TempleScriptureCategoryController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [TempleScriptureCategoryController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [TempleScriptureCategoryController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [TempleScriptureCategoryController::class, 'destroy'])->whereNumber('id')->name('delete');
});
