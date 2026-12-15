<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Monastic\MonasticController;
use Illuminate\Support\Facades\Route;

Route::prefix('monastics')->as('monastic.')->group(function () {
    Route::get('', [MonasticController::class, 'index'])->name('index');
    Route::get('/users/search', [MonasticController::class, 'searchUsers'])->name('users.search');
    Route::get('/create', [MonasticController::class, 'create'])->name('create');
    Route::post('/create', [MonasticController::class, 'store'])->name('store');
    Route::get('{id}', [MonasticController::class, 'edit'])->name('detail');
    Route::put('/edit/{id}', [MonasticController::class, 'update'])->name('update');
    Route::get('/delete/{id}', [MonasticController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('/detail/{id}', [MonasticController::class, 'destroy'])->name('delete');
});
