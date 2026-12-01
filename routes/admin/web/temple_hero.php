<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHero\TempleHeroController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-hero')->as('temple-hero.')->group(function () {
    Route::get('', [TempleHeroController::class, 'index'])->name('list');
    Route::post('', [TempleHeroController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [TempleHeroController::class, 'show'])->name('show');
    Route::put('/update/{id}', [TempleHeroController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [TempleHeroController::class, 'destroy'])->name('delete');
});
