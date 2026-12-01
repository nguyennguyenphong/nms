<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\MediaFolder\MediaFolderController;
use Illuminate\Support\Facades\Route;

Route::prefix('media-folder')->as('media-folder.')->group(function () {
    Route::get('', [MediaFolderController::class, 'index'])->name('list');
    Route::get('/create', [MediaFolderController::class, 'create'])->name('create');
    Route::post('', [MediaFolderController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [MediaFolderController::class, 'show'])->name('show');
    Route::get('{code}/delete', [MediaFolderController::class, 'confirmDelete'])->name('confirmDelete');
    Route::put('/update/{code}', [MediaFolderController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [MediaFolderController::class, 'destroy'])->name('delete');
});
