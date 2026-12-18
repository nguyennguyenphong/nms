<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PasswordResetToken\PasswordResetTokenController;
use Illuminate\Support\Facades\Route;

Route::prefix('password-reset-token')->as('password-reset-token.')->group(function () {
    Route::get('', [PasswordResetTokenController::class, 'index'])->name('index');
    Route::post('', [PasswordResetTokenController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [PasswordResetTokenController::class, 'show'])->name('show');
    Route::put('/update/{id}', [PasswordResetTokenController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [PasswordResetTokenController::class, 'destroy'])->name('delete');
});
