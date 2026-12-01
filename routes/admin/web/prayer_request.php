<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PrayerRequest\PrayerRequestController;
use Illuminate\Support\Facades\Route;

Route::prefix('prayer-request')->as('prayer-request.')->group(function () {
    Route::get('', [PrayerRequestController::class, 'index'])->name('list');
    Route::post('', [PrayerRequestController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [PrayerRequestController::class, 'show'])->name('show');
    Route::put('/update/{code}', [PrayerRequestController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [PrayerRequestController::class, 'destroy'])->name('delete');
});
