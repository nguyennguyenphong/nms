<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNews\TempleNewsController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-news')->as('temple-news.')->group(function () {
    Route::get('', [TempleNewsController::class, 'index'])->name('index');
    Route::get('create', [TempleNewsController::class, 'create'])->name('create');
    Route::post('', [TempleNewsController::class, 'store'])->name('store');
    Route::get('{code}', [TempleNewsController::class, 'detail'])->name('detail');
    Route::put('{code}', [TempleNewsController::class, 'update'])->name('update');
    Route::get('{code}/delete', [TempleNewsController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [TempleNewsController::class, 'destroy'])->name('delete');
});
