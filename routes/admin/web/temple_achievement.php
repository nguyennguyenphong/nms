<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAchievement\TempleAchievementController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-achievement')->as('temple-achievement.')->group(function () {
    Route::get('', [TempleAchievementController::class, 'index'])->name('list');
    Route::post('', [TempleAchievementController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [TempleAchievementController::class, 'show'])->name('show');
    Route::put('/update/{code}', [TempleAchievementController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [TempleAchievementController::class, 'destroy'])->name('delete');
});
