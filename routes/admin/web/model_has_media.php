<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\ModelHasMedia\ModelHasMediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('model-has-media')->as('model-has-media.')->group(function () {
    Route::get('', [ModelHasMediaController::class, 'index'])->name('index');
    Route::post('', [ModelHasMediaController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ModelHasMediaController::class, 'show'])->name('show');
    Route::put('/update/{id}', [ModelHasMediaController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ModelHasMediaController::class, 'destroy'])->name('delete');
});
