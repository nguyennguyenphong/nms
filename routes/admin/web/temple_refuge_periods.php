<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleRefugePeriods\TempleRefugePeriodsController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-refuge-periods')->as('temple-refuge-periods.')->group(function () {
    Route::get('', [TempleRefugePeriodsController::class, 'index'])
        ->middleware('permission:temple_refuge_periods.read')
        ->name('index');
    Route::get('/create', [TempleRefugePeriodsController::class, 'create'])
        ->middleware('permission:temple_refuge_periods.create')
        ->name('create');
    Route::post('', [TempleRefugePeriodsController::class, 'store'])
        ->middleware('permission:temple_refuge_periods.create')
        ->name('store');
    Route::get('/{id}', [TempleRefugePeriodsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:temple_refuge_periods.read')
        ->name('show');
    Route::get('/{id}/delete', [TempleRefugePeriodsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:temple_refuge_periods.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [TempleRefugePeriodsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:temple_refuge_periods.update')
        ->name('update');
    Route::delete('/{id}', [TempleRefugePeriodsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:temple_refuge_periods.delete')
        ->name('destroy');
});
