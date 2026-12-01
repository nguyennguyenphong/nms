<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerTeamMember\VolunteerTeamMemberController;
use Illuminate\Support\Facades\Route;

Route::prefix('volunteer-team-member')->as('volunteer-team-member.')->group(function () {
    Route::get('', [VolunteerTeamMemberController::class, 'index'])->name('list');
    Route::post('', [VolunteerTeamMemberController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [VolunteerTeamMemberController::class, 'show'])->name('show');
    Route::put('/update/{id}', [VolunteerTeamMemberController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [VolunteerTeamMemberController::class, 'destroy'])->name('delete');
});
