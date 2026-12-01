<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleTag\TempleTagController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-tag')->as('temple-tag.')->group(function () {
    Route::get('', [TempleTagController::class, 'index'])->name('list');
    Route::post('', [TempleTagController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [TempleTagController::class, 'show'])->name('show');
    Route::put('/update/{id}', [TempleTagController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [TempleTagController::class, 'destroy'])->name('delete');
});
