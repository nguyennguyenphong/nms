<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleGalleryCategory\TempleGalleryCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-gallery-category')->as('temple-gallery-category.')->group(function () {
    Route::get('', [TempleGalleryCategoryController::class, 'index'])->name('index');
    Route::get('create', [TempleGalleryCategoryController::class, 'create'])->name('create');
    Route::post('', [TempleGalleryCategoryController::class, 'store'])->name('store');
    Route::get('{code}', [TempleGalleryCategoryController::class, 'detail'])->name('detail');
    Route::put('{code}', [TempleGalleryCategoryController::class, 'update'])->name('update');
    Route::get('{code}/delete', [TempleGalleryCategoryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [TempleGalleryCategoryController::class, 'destroy'])->name('delete');
});
