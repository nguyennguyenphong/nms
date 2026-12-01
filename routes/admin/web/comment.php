<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Comment\CommentController;
use Illuminate\Support\Facades\Route;

Route::prefix('comment')->as('comment.')->group(function () {
    Route::get('', [CommentController::class, 'index'])->name('list');
    Route::post('', [CommentController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [CommentController::class, 'show'])->name('show');
    Route::put('/update/{code}', [CommentController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [CommentController::class, 'destroy'])->name('delete');
});
