<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Like\LikeController;
use Illuminate\Support\Facades\Route;

Route::prefix('like')->as('like.')->group(function () {
    Route::get('', [LikeController::class, 'index'])->name('index');
    Route::post('', [LikeController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [LikeController::class, 'show'])->name('show');
    Route::put('/update/{id}', [LikeController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [LikeController::class, 'destroy'])->name('delete');
});
