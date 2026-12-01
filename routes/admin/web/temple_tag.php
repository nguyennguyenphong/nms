<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleTag\TempleTagController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-tag')->as('temple-tag.')->group(function () {
    Route::get('', [TempleTagController::class, 'index'])->name('list');
    Route::post('', [TempleTagController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [TempleTagController::class, 'show'])->name('show');
    Route::put('/update/{code}', [TempleTagController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [TempleTagController::class, 'destroy'])->name('delete');
});
