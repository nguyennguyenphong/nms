<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNews\TempleNewsController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-news')->as('temple-news.')->group(function () {
    Route::get('', [TempleNewsController::class, 'index'])->name('index');
    Route::get('create', [TempleNewsController::class, 'create'])->name('create');
    Route::post('', [TempleNewsController::class, 'store'])->name('store');
    Route::get('{id}', [TempleNewsController::class, 'detail'])->name('detail');
    Route::put('{id}', [TempleNewsController::class, 'update'])->name('update');
    Route::get('{id}/delete', [TempleNewsController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{id}', [TempleNewsController::class, 'destroy'])->name('delete');
});
