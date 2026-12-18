<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Pages\PagesController;
use Illuminate\Support\Facades\Route;

Route::prefix('pages')->as('pages.')->group(function () {
    Route::get('', [PagesController::class, 'index'])
        ->middleware('permission:pages.read')
        ->name('index');
    Route::get('/create', [PagesController::class, 'create'])
        ->middleware('permission:pages.create')
        ->name('create');
    Route::post('', [PagesController::class, 'store'])
        ->middleware('permission:pages.create')
        ->name('store');
    Route::get('/{id}', [PagesController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:pages.read')
        ->name('show');
    Route::get('/{id}/delete', [PagesController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:pages.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [PagesController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:pages.update')
        ->name('update');
    Route::delete('/{id}', [PagesController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:pages.delete')
        ->name('destroy');
});
