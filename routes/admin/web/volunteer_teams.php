<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeams\VolunteerTeamsController;
use Illuminate\Support\Facades\Route;

Route::prefix('volunteer-teams')->as('volunteer-teams.')->group(function () {
    Route::get('', [VolunteerTeamsController::class, 'index'])
        ->middleware('permission:volunteer_teams.read')
        ->name('index');
    Route::get('/create', [VolunteerTeamsController::class, 'create'])
        ->middleware('permission:volunteer_teams.create')
        ->name('create');
    Route::post('', [VolunteerTeamsController::class, 'store'])
        ->middleware('permission:volunteer_teams.create')
        ->name('store');
    Route::get('/{id}', [VolunteerTeamsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_teams.read')
        ->name('show');
    Route::get('/{id}/delete', [VolunteerTeamsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_teams.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [VolunteerTeamsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_teams.update')
        ->name('update');
    Route::delete('/{id}', [VolunteerTeamsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_teams.delete')
        ->name('destroy');
});
