<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Comments\CommentsController;
use Illuminate\Support\Facades\Route;

Route::prefix('comments')->as('comments.')->group(function () {
    Route::get('', [CommentsController::class, 'index'])
        ->middleware('permission:comments.read')
        ->name('index');
    Route::get('/create', [CommentsController::class, 'create'])
        ->middleware('permission:comments.create')
        ->name('create');
    Route::post('', [CommentsController::class, 'store'])
        ->middleware('permission:comments.create')
        ->name('store');
    Route::get('/{id}', [CommentsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:comments.read')
        ->name('show');
    Route::get('/{id}/delete', [CommentsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:comments.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [CommentsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:comments.update')
        ->name('update');
    Route::delete('/{id}', [CommentsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:comments.delete')
        ->name('destroy');
});
