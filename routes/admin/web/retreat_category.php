<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\RetreatCategory\RetreatCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('retreat-category')->as('retreat-category.')->group(function () {
    Route::get('', [RetreatCategoryController::class, 'index'])->name('index');
    Route::get('list', [RetreatCategoryController::class, 'index'])->name('list'); // alias for backward-compatibility
    Route::get('create', [RetreatCategoryController::class, 'create'])->name('create');
    Route::post('', [RetreatCategoryController::class, 'store'])->name('store');
    Route::get('{id}', [RetreatCategoryController::class, 'detail'])->name('detail');
    Route::get('edit/{id}', [RetreatCategoryController::class, 'detail'])->name('show'); // alias
    Route::put('{id}', [RetreatCategoryController::class, 'update'])->name('update');
    Route::put('update/{id}', [RetreatCategoryController::class, 'update']);
    Route::get('{id}/delete', [RetreatCategoryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::get('delete/{id}', [RetreatCategoryController::class, 'confirmDelete']);
    Route::delete('{id}', [RetreatCategoryController::class, 'destroy'])->name('delete');
    Route::delete('delete/{id}', [RetreatCategoryController::class, 'destroy']);
});
