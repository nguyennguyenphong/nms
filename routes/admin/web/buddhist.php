<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Buddhist\BuddhistController;
use Illuminate\Support\Facades\Route;

Route::prefix('buddhists')->as('buddhist.')->group(function () {
    Route::get('', [BuddhistController::class, 'index'])->name('index');
    Route::get('/create', [BuddhistController::class, 'create'])->name('create');
    Route::post('/create', [BuddhistController::class, 'store'])->name('store');
    Route::get('/update/{code}', [BuddhistController::class, 'edit'])->name('edit');
    Route::put('/update/{code}', [BuddhistController::class, 'update'])->name('update');
    Route::get('/delete/{code}', [BuddhistController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('/detail/{code}', [BuddhistController::class, 'destroy'])->name('delete');
});
