<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleTags\TempleTagsController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-tags')->as('temple-tags.')->group(function () {
    Route::get('', [TempleTagsController::class, 'index'])
        ->middleware('permission:temple_tags.read')
        ->name('index');
    Route::get('/create', [TempleTagsController::class, 'create'])
        ->middleware('permission:temple_tags.create')
        ->name('create');
    Route::post('', [TempleTagsController::class, 'store'])
        ->middleware('permission:temple_tags.create')
        ->name('store');
    Route::get('/{id}', [TempleTagsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:temple_tags.read')
        ->name('show');
    Route::get('/{id}/delete', [TempleTagsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:temple_tags.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [TempleTagsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:temple_tags.update')
        ->name('update');
    Route::delete('/{id}', [TempleTagsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:temple_tags.delete')
        ->name('destroy');
});
