<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Faq\FaqController;
use Illuminate\Support\Facades\Route;

Route::prefix('faq')->as('faq.')->group(function () {
    Route::get('', [FaqController::class, 'index'])->name('list');
    Route::post('', [FaqController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [FaqController::class, 'show'])->name('show');
    Route::put('/update/{id}', [FaqController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [FaqController::class, 'destroy'])->name('delete');
});
