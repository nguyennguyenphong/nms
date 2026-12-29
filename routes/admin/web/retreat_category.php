<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\RetreatCategory\RetreatCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('retreat-category')->as('retreat-category.')->group(function () {
    Route::get('', [RetreatCategoryController::class, 'index'])->name('index');
    Route::get('create', [RetreatCategoryController::class, 'create'])->name('create');
    Route::post('', [RetreatCategoryController::class, 'store'])->name('store');
    Route::get('{id}', [RetreatCategoryController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [RetreatCategoryController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [RetreatCategoryController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [RetreatCategoryController::class, 'destroy'])->whereNumber('id')->name('delete');
});
