<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Model\ModelController;
use Illuminate\Support\Facades\Route;

Route::prefix('model')->as('model.')->group(function () {
    Route::get('', [ModelController::class, 'index'])->name('index');
    Route::post('', [ModelController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ModelController::class, 'show'])->name('show');
    Route::put('/update/{id}', [ModelController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ModelController::class, 'destroy'])->name('delete');
});
