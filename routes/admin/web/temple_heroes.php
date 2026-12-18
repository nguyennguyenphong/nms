<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHeroes\TempleHeroesController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-heroes')->as('temple-heroes.')->group(function () {
    Route::get('', [TempleHeroesController::class, 'index'])
        ->middleware('permission:temple_heroes.read')
        ->name('index');
    Route::get('/create', [TempleHeroesController::class, 'create'])
        ->middleware('permission:temple_heroes.create')
        ->name('create');
    Route::post('', [TempleHeroesController::class, 'store'])
        ->middleware('permission:temple_heroes.create')
        ->name('store');
    Route::get('/{id}', [TempleHeroesController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:temple_heroes.read')
        ->name('show');
    Route::get('/{id}/delete', [TempleHeroesController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:temple_heroes.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [TempleHeroesController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:temple_heroes.update')
        ->name('update');
    Route::delete('/{id}', [TempleHeroesController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:temple_heroes.delete')
        ->name('destroy');
});
