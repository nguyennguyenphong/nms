<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Retreat\RetreatController;
use Illuminate\Support\Facades\Route;

Route::prefix('retreat')->as('retreat.')->group(function () {
    Route::get('', [RetreatController::class, 'index'])->name('index');
    Route::get('list', [RetreatController::class, 'index'])->name('list'); // alias for backward-compatibility
    Route::get('create', [RetreatController::class, 'create'])->name('create');
    Route::post('', [RetreatController::class, 'store'])->name('store');
    Route::post('store', [RetreatController::class, 'store']);
    Route::get('{code}', [RetreatController::class, 'detail'])->name('detail');
    Route::get('edit/{code}', [RetreatController::class, 'detail'])->name('edit'); // alias
    Route::get('review/{code}', [RetreatController::class, 'detail'])->name('review'); // alias
    Route::put('{code}', [RetreatController::class, 'update'])->name('update');
    Route::put('update/{code}', [RetreatController::class, 'update']);
    Route::get('{code}/delete', [RetreatController::class, 'confirmDelete'])->name('confirmDelete');
    Route::get('delete/{code}', [RetreatController::class, 'confirmDelete']);
    Route::delete('{code}', [RetreatController::class, 'destroy'])->name('delete');
    Route::delete('delete/{code}', [RetreatController::class, 'destroy']);
});
