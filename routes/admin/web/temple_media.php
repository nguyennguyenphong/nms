<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleMedia\TempleMediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-media')->as('temple-media.')->group(function () {
    Route::get('', [TempleMediaController::class, 'index'])->name('list');
    Route::get('/create', [TempleMediaController::class, 'create'])->name('create');
    Route::post('', [TempleMediaController::class, 'store'])->name('store');
    Route::post('upload-editor', [TempleMediaController::class, 'uploadEditor'])->middleware('throttle:30,1')->name('upload-editor');
    Route::get('/edit/{code}', [TempleMediaController::class, 'show'])->name('show');
    Route::get('{code}/delete', [TempleMediaController::class, 'confirmDelete'])->name('confirmDelete');
    Route::put('/update/{code}', [TempleMediaController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [TempleMediaController::class, 'destroy'])->name('delete');
});
