<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PrayerRequest\PrayerRequestController;
use Illuminate\Support\Facades\Route;

Route::prefix('prayer-request')->as('prayer-request.')->group(function () {
    Route::get('', [PrayerRequestController::class, 'index'])->name('index');
    Route::post('', [PrayerRequestController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [PrayerRequestController::class, 'show'])->name('show');
    Route::put('/update/{id}', [PrayerRequestController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [PrayerRequestController::class, 'destroy'])->name('delete');
});
