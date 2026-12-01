<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeam\VolunteerTeamController;
use Illuminate\Support\Facades\Route;

Route::prefix('volunteer-team')->as('volunteer-team.')->group(function () {
    Route::get('', [VolunteerTeamController::class, 'index'])->name('list');
    Route::post('', [VolunteerTeamController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [VolunteerTeamController::class, 'show'])->name('show');
    Route::put('/update/{code}', [VolunteerTeamController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [VolunteerTeamController::class, 'destroy'])->name('delete');
});
