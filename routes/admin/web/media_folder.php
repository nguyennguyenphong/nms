<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\MediaFolder\MediaFolderController;
use Illuminate\Support\Facades\Route;

Route::prefix('media-folder')->as('media-folder.')->group(function () {
    Route::get('', [MediaFolderController::class, 'index'])->name('index');
    Route::get('/create', [MediaFolderController::class, 'create'])->name('create');
    Route::post('', [MediaFolderController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [MediaFolderController::class, 'show'])->name('show');
    Route::get('{id}/delete', [MediaFolderController::class, 'confirmDelete'])->name('confirmDelete');
    Route::put('/update/{id}', [MediaFolderController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [MediaFolderController::class, 'destroy'])->name('delete');
});
