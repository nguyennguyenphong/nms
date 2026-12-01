<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerAssignment\VolunteerAssignmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('volunteer-assignment')->as('volunteer-assignment.')->group(function () {
    Route::get('', [VolunteerAssignmentController::class, 'index'])->name('list');
    Route::post('', [VolunteerAssignmentController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [VolunteerAssignmentController::class, 'show'])->name('show');
    Route::put('/update/{id}', [VolunteerAssignmentController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [VolunteerAssignmentController::class, 'destroy'])->name('delete');
});
