<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\UserSession\UserSessionController;
use Illuminate\Support\Facades\Route;

Route::prefix('user-session')->as('user-session.')->group(function () {
    Route::get('', [UserSessionController::class, 'index'])->name('list');
    Route::post('', [UserSessionController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [UserSessionController::class, 'show'])->name('show');
    Route::put('/update/{id}', [UserSessionController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [UserSessionController::class, 'destroy'])->name('delete');
});
