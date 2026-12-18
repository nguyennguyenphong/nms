<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\MemorialTablet\MemorialTabletController;
use Illuminate\Support\Facades\Route;

Route::prefix('memorial-tablet')->as('memorial-tablet.')->group(function () {
    Route::get('', [MemorialTabletController::class, 'index'])->name('index');
    Route::post('', [MemorialTabletController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [MemorialTabletController::class, 'show'])->name('show');
    Route::put('/update/{id}', [MemorialTabletController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [MemorialTabletController::class, 'destroy'])->name('delete');
});
