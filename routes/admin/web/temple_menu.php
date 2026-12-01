<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleMenu\TempleMenuController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-menu')->as('temple-menu.')->group(function () {
    Route::get('', [TempleMenuController::class, 'index'])->name('list');
    Route::post('', [TempleMenuController::class, 'store'])->name('store');
    Route::get('/create', [TempleMenuController::class, 'create'])->name('create');
    Route::get('/edit/{code}', [TempleMenuController::class, 'show'])->name('show');
    Route::put('/update/{code}', [TempleMenuController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [TempleMenuController::class, 'destroy'])->name('delete');
});
