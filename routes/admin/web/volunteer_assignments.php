<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerAssignments\VolunteerAssignmentsController;
use Illuminate\Support\Facades\Route;

Route::prefix('volunteer-assignments')->as('volunteer-assignments.')->group(function () {
    Route::get('', [VolunteerAssignmentsController::class, 'index'])
        ->middleware('permission:volunteer_assignments.read')
        ->name('index');
    Route::get('/create', [VolunteerAssignmentsController::class, 'create'])
        ->middleware('permission:volunteer_assignments.create')
        ->name('create');
    Route::get('/select-options', [VolunteerAssignmentsController::class, 'selectOptions'])
        ->middleware('permission:volunteer_assignments.read')
        ->name('selectOptions');
    Route::post('', [VolunteerAssignmentsController::class, 'store'])
        ->middleware('permission:volunteer_assignments.create')
        ->name('store');
    Route::get('/{id}', [VolunteerAssignmentsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_assignments.read')
        ->name('show');
    Route::get('/{id}/delete', [VolunteerAssignmentsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_assignments.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [VolunteerAssignmentsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_assignments.update')
        ->name('update');
    Route::delete('/{id}', [VolunteerAssignmentsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_assignments.delete')
        ->name('destroy');
});
