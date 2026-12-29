<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Retreat\RetreatController;
use Illuminate\Support\Facades\Route;

Route::prefix('retreat')->as('retreat.')->group(function () {
    Route::get('', [RetreatController::class, 'index'])->name('index');
    Route::get('create', [RetreatController::class, 'create'])->name('create');
    Route::post('', [RetreatController::class, 'store'])->name('store');
    Route::get('{id}', [RetreatController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [RetreatController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [RetreatController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [RetreatController::class, 'destroy'])->whereNumber('id')->name('delete');
});
