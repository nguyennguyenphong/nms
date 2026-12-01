<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\RetreatCategory\RetreatCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('retreat-category')->as('retreat-category.')->group(function () {
    Route::get('', [RetreatCategoryController::class, 'index'])->name('index');
    Route::get('list', [RetreatCategoryController::class, 'index'])->name('list'); // alias for backward-compatibility
    Route::get('create', [RetreatCategoryController::class, 'create'])->name('create');
    Route::post('', [RetreatCategoryController::class, 'store'])->name('store');
    Route::get('{code}', [RetreatCategoryController::class, 'detail'])->name('detail');
    Route::get('edit/{code}', [RetreatCategoryController::class, 'detail'])->name('show'); // alias
    Route::put('{code}', [RetreatCategoryController::class, 'update'])->name('update');
    Route::put('update/{code}', [RetreatCategoryController::class, 'update']);
    Route::get('{code}/delete', [RetreatCategoryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::get('delete/{code}', [RetreatCategoryController::class, 'confirmDelete']);
    Route::delete('{code}', [RetreatCategoryController::class, 'destroy'])->name('delete');
    Route::delete('delete/{code}', [RetreatCategoryController::class, 'destroy']);
});
