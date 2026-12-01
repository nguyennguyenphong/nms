<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Model\ModelController;
use Illuminate\Support\Facades\Route;

Route::prefix('model')->as('model.')->group(function () {
    Route::get('', [ModelController::class, 'index'])->name('list');
    Route::post('', [ModelController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [ModelController::class, 'show'])->name('show');
    Route::put('/update/{code}', [ModelController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [ModelController::class, 'destroy'])->name('delete');
});
