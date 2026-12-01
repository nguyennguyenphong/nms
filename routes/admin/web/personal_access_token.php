<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PersonalAccessToken\PersonalAccessTokenController;
use Illuminate\Support\Facades\Route;

Route::prefix('personal-access-token')->as('personal-access-token.')->group(function () {
    Route::get('', [PersonalAccessTokenController::class, 'index'])->name('list');
    Route::post('', [PersonalAccessTokenController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [PersonalAccessTokenController::class, 'show'])->name('show');
    Route::put('/update/{code}', [PersonalAccessTokenController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [PersonalAccessTokenController::class, 'destroy'])->name('delete');
});
