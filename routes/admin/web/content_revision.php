<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\ContentRevision\ContentRevisionController;
use Illuminate\Support\Facades\Route;

Route::prefix('content-revision')->as('content-revision.')->group(function () {
    Route::get('', [ContentRevisionController::class, 'index'])->name('index');
    Route::post('', [ContentRevisionController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ContentRevisionController::class, 'show'])->name('show');
    Route::put('/update/{id}', [ContentRevisionController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ContentRevisionController::class, 'destroy'])->name('delete');
});
