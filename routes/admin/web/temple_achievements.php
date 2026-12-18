<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAchievements\TempleAchievementsController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-achievements')->as('temple-achievements.')->group(function () {
    Route::get('', [TempleAchievementsController::class, 'index'])
        ->middleware('permission:temple_achievements.read')
        ->name('index');
    Route::get('/create', [TempleAchievementsController::class, 'create'])
        ->middleware('permission:temple_achievements.create')
        ->name('create');
    Route::post('', [TempleAchievementsController::class, 'store'])
        ->middleware('permission:temple_achievements.create')
        ->name('store');
    Route::get('/{id}', [TempleAchievementsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:temple_achievements.read')
        ->name('show');
    Route::get('/{id}/delete', [TempleAchievementsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:temple_achievements.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [TempleAchievementsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:temple_achievements.update')
        ->name('update');
    Route::delete('/{id}', [TempleAchievementsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:temple_achievements.delete')
        ->name('destroy');
});
