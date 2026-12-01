<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\MemorialTablet\MemorialTabletController;
use Illuminate\Support\Facades\Route;

Route::prefix('memorial-tablet')->as('memorial-tablet.')->group(function () {
    Route::get('', [MemorialTabletController::class, 'index'])->name('list');
    Route::post('', [MemorialTabletController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [MemorialTabletController::class, 'show'])->name('show');
    Route::put('/update/{code}', [MemorialTabletController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [MemorialTabletController::class, 'destroy'])->name('delete');
});
