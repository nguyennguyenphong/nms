<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Monastic\MonasticController;
use Illuminate\Support\Facades\Route;

Route::prefix('monastics')->as('monastic.')->group(function () {
    Route::get('', [MonasticController::class, 'index'])->name('index');
    Route::get('/create', [MonasticController::class, 'create'])->name('create');
    Route::post('/create', [MonasticController::class, 'store'])->name('store');
    Route::get('{code}', [MonasticController::class, 'edit'])->name('detail');
    Route::put('/edit/{code}', [MonasticController::class, 'update'])->name('update');
    Route::get('/delete/{code}', [MonasticController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('/detail/{code}', [MonasticController::class, 'destroy'])->name('delete');
});
