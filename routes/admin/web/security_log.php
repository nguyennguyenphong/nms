<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\SecurityLog\SecurityLogController;
use Illuminate\Support\Facades\Route;

Route::prefix('security-log')->as('security-log.')->group(function () {
    Route::get('', [SecurityLogController::class, 'index'])->name('list');
    Route::post('', [SecurityLogController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [SecurityLogController::class, 'show'])->name('show');
    Route::put('/update/{id}', [SecurityLogController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [SecurityLogController::class, 'destroy'])->name('delete');
});
