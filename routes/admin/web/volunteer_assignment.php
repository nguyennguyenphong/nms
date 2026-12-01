<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\VolunteerAssignment\VolunteerAssignmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('volunteer-assignment')->as('volunteer-assignment.')->group(function () {
    Route::get('', [VolunteerAssignmentController::class, 'index'])->name('list');
    Route::post('', [VolunteerAssignmentController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [VolunteerAssignmentController::class, 'show'])->name('show');
    Route::put('/update/{code}', [VolunteerAssignmentController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [VolunteerAssignmentController::class, 'destroy'])->name('delete');
});
