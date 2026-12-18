<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\EventRegistration\EventRegistrationController;
use Illuminate\Support\Facades\Route;

Route::prefix('event-registration')->as('event-registration.')->group(function () {
    Route::get('', [EventRegistrationController::class, 'index'])->name('index');
    Route::post('', [EventRegistrationController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [EventRegistrationController::class, 'show'])->name('show');
    Route::put('/update/{id}', [EventRegistrationController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [EventRegistrationController::class, 'destroy'])->name('delete');
});
