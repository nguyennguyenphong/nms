<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleRefugeRegistrations\TempleRefugeRegistrationsController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-refuge-registrations')->as('temple-refuge-registrations.')->group(function () {
    Route::get('', [TempleRefugeRegistrationsController::class, 'index'])
        ->middleware('permission:temple_refuge_registrations.read')
        ->name('index');
    Route::get('/create', [TempleRefugeRegistrationsController::class, 'create'])
        ->middleware('permission:temple_refuge_registrations.create')
        ->name('create');
    Route::post('', [TempleRefugeRegistrationsController::class, 'store'])
        ->middleware('permission:temple_refuge_registrations.create')
        ->name('store');
    Route::post('/periods', [TempleRefugeRegistrationsController::class, 'savePeriod'])
        ->middleware('permission:temple_refuge_registrations.update')
        ->name('periods.store');
    Route::put('/periods/{periodId}', [TempleRefugeRegistrationsController::class, 'savePeriod'])
        ->whereNumber('periodId')
        ->middleware('permission:temple_refuge_registrations.update')
        ->name('periods.update');
    Route::patch('/periods/{periodId}/toggle', [TempleRefugeRegistrationsController::class, 'togglePeriod'])
        ->whereNumber('periodId')
        ->middleware('permission:temple_refuge_registrations.update')
        ->name('periods.toggle');
    Route::get('/{id}', [TempleRefugeRegistrationsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:temple_refuge_registrations.read')
        ->name('show');
    Route::get('/{id}/delete', [TempleRefugeRegistrationsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:temple_refuge_registrations.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [TempleRefugeRegistrationsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:temple_refuge_registrations.update')
        ->name('update');
    Route::delete('/{id}', [TempleRefugeRegistrationsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:temple_refuge_registrations.delete')
        ->name('destroy');
});
