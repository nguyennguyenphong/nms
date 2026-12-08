<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNews\TempleNewsController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-news')->as('temple-news.')->group(function () {
    Route::get('', [TempleNewsController::class, 'index'])->name('index');
    Route::get('create', [TempleNewsController::class, 'create'])->name('create');
    Route::post('', [TempleNewsController::class, 'store'])->name('store');
    Route::get('{id}', [TempleNewsController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [TempleNewsController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [TempleNewsController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [TempleNewsController::class, 'destroy'])->whereNumber('id')->name('delete');
});
