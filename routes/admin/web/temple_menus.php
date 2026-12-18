<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleMenus\TempleMenusController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-menus')->as('temple-menus.')->group(function () {
    Route::get('', [TempleMenusController::class, 'index'])
        ->middleware('permission:temple_menus.read')
        ->name('index');
    Route::get('/create', [TempleMenusController::class, 'create'])
        ->middleware('permission:temple_menus.create')
        ->name('create');
    Route::post('', [TempleMenusController::class, 'store'])
        ->middleware('permission:temple_menus.create')
        ->name('store');
    Route::get('/{id}', [TempleMenusController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:temple_menus.read')
        ->name('show');
    Route::get('/{id}/delete', [TempleMenusController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:temple_menus.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [TempleMenusController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:temple_menus.update')
        ->name('update');
    Route::delete('/{id}', [TempleMenusController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:temple_menus.delete')
        ->name('destroy');
});
