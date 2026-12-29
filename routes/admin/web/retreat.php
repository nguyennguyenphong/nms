<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Retreat\RetreatController;
use Illuminate\Support\Facades\Route;

Route::prefix('retreat')->as('retreat.')->group(function () {
    Route::get('', [RetreatController::class, 'index'])->name('index');
    Route::get('create', [RetreatController::class, 'create'])->name('create');
    Route::post('', [RetreatController::class, 'store'])->name('store');
    Route::post('store', [RetreatController::class, 'store'])->name('alias.store');
    Route::get('{id}', [RetreatController::class, 'detail'])->name('detail');
    Route::get('edit/{id}', [RetreatController::class, 'detail'])->name('edit'); // alias
    Route::get('review/{id}', [RetreatController::class, 'detail'])->name('review'); // alias
    Route::put('{id}', [RetreatController::class, 'update'])->name('update');
    Route::put('update/{id}', [RetreatController::class, 'update'])->name('alias.update');
    Route::get('{id}/delete', [RetreatController::class, 'confirmDelete'])->name('confirmDelete');
    Route::get('delete/{id}', [RetreatController::class, 'confirmDelete'])->name('alias.confirmDelete');
    Route::delete('{id}', [RetreatController::class, 'destroy'])->name('delete');
    Route::delete('delete/{id}', [RetreatController::class, 'destroy'])->name('alias.delete');
});
