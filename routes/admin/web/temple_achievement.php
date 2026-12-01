<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAchievement\TempleAchievementController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-achievement')->as('temple-achievement.')->group(function () {
    Route::get('', [TempleAchievementController::class, 'index'])->name('list');
    Route::post('', [TempleAchievementController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [TempleAchievementController::class, 'show'])->name('show');
    Route::put('/update/{id}', [TempleAchievementController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [TempleAchievementController::class, 'destroy'])->name('delete');
});
