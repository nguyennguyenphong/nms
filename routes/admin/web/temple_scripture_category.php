<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleScriptureCategory\TempleScriptureCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-scripture-category')->as('temple-scripture-category.')->group(function () {
    Route::get('', [TempleScriptureCategoryController::class, 'index'])->name('index');
    Route::get('create', [TempleScriptureCategoryController::class, 'create'])->name('create');
    Route::post('', [TempleScriptureCategoryController::class, 'store'])->name('store');
    Route::get('{code}', [TempleScriptureCategoryController::class, 'detail'])->name('detail');
    Route::put('{code}', [TempleScriptureCategoryController::class, 'update'])->name('update');
    Route::get('{code}/delete', [TempleScriptureCategoryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [TempleScriptureCategoryController::class, 'destroy'])->name('delete');
});

