<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Bookmark\BookmarkController;
use Illuminate\Support\Facades\Route;

Route::prefix('bookmark')->as('bookmark.')->group(function () {
    Route::get('', [BookmarkController::class, 'index'])->name('index');
    Route::post('', [BookmarkController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [BookmarkController::class, 'show'])->name('show');
    Route::put('/update/{id}', [BookmarkController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [BookmarkController::class, 'destroy'])->name('delete');
});
