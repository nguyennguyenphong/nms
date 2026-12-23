<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeamMembers\VolunteerTeamMembersController;
use Illuminate\Support\Facades\Route;

Route::prefix('volunteer-team-members')->as('volunteer-team-members.')->group(function () {
    Route::get('', [VolunteerTeamMembersController::class, 'index'])
        ->middleware('permission:volunteer_team_members.read')
        ->name('index');
    Route::get('/create', [VolunteerTeamMembersController::class, 'create'])
        ->middleware('permission:volunteer_team_members.create')
        ->name('create');
    Route::get('/select-options', [VolunteerTeamMembersController::class, 'selectOptions'])
        ->middleware(['permission:volunteer_team_members.read', 'throttle:60,1'])
        ->name('selectOptions');
    Route::get('/export-excel', [VolunteerTeamMembersController::class, 'exportExcel'])
        ->middleware(['permission:volunteer_team_members.read', 'throttle:20,1'])
        ->name('exportExcel');
    Route::post('', [VolunteerTeamMembersController::class, 'store'])
        ->middleware('permission:volunteer_team_members.create')
        ->name('store');
    Route::get('/{id}', [VolunteerTeamMembersController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_team_members.read')
        ->name('show');
    Route::get('/{id}/delete', [VolunteerTeamMembersController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_team_members.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [VolunteerTeamMembersController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_team_members.update')
        ->name('update');
    Route::delete('/{id}', [VolunteerTeamMembersController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:volunteer_team_members.delete')
        ->name('destroy');
});
