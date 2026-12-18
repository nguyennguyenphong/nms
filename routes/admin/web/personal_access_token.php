<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PersonalAccessToken\PersonalAccessTokenController;
use Illuminate\Support\Facades\Route;

Route::prefix('personal-access-token')->as('personal-access-token.')->group(function () {
    Route::get('', [PersonalAccessTokenController::class, 'index'])->name('index');
    Route::post('', [PersonalAccessTokenController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [PersonalAccessTokenController::class, 'show'])->name('show');
    Route::put('/update/{id}', [PersonalAccessTokenController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [PersonalAccessTokenController::class, 'destroy'])->name('delete');
});
