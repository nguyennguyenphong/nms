<?php

declare(strict_types=1);

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleGallery\TempleGalleryController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-gallery')->as('temple-gallery.')->group(function () {
    Route::get('', [TempleGalleryController::class, 'index'])->name('index');
    Route::get('create', [TempleGalleryController::class, 'create'])->name('create');
    Route::post('', [TempleGalleryController::class, 'store'])->name('store');
    Route::get('{id}', [TempleGalleryController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [TempleGalleryController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [TempleGalleryController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [TempleGalleryController::class, 'destroy'])->whereNumber('id')->name('delete');
});
