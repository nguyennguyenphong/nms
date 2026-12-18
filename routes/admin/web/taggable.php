<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Taggable\TaggableController;
use Illuminate\Support\Facades\Route;

Route::prefix('taggable')->as('taggable.')->group(function () {
    Route::get('', [TaggableController::class, 'index'])->name('index');
    Route::post('', [TaggableController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [TaggableController::class, 'show'])->name('show');
    Route::put('/update/{id}', [TaggableController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [TaggableController::class, 'destroy'])->name('delete');
});
