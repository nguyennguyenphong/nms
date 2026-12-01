<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Buddhist\BuddhistController;
use Illuminate\Support\Facades\Route;

Route::prefix('buddhists')->as('buddhist.')->group(function () {
    Route::get('', [BuddhistController::class, 'index'])->name('index');
    Route::get('/create', [BuddhistController::class, 'create'])->name('create');
    Route::post('/create', [BuddhistController::class, 'store'])->name('store');
    Route::get('/update/{id}', [BuddhistController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [BuddhistController::class, 'update'])->name('update');
    Route::get('/delete/{id}', [BuddhistController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('/detail/{id}', [BuddhistController::class, 'destroy'])->name('delete');
});
