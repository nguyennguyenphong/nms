<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleGallery\TempleGalleryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-gallery')->as('temple-gallery.')->group(function () {
    Route::get('', [TempleGalleryController::class, 'index'])->name('index');
    Route::get('create', [TempleGalleryController::class, 'create'])->name('create');
    Route::post('', [TempleGalleryController::class, 'store'])->name('store');
    Route::get('{code}', [TempleGalleryController::class, 'detail'])->name('detail');
    Route::put('{code}', [TempleGalleryController::class, 'update'])->name('update');
    Route::get('{code}/delete', [TempleGalleryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [TempleGalleryController::class, 'destroy'])->name('delete');
});
