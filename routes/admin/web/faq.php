<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Faq\FaqController;
use Illuminate\Support\Facades\Route;

Route::prefix('faq')->as('faq.')->group(function () {
    Route::get('', [FaqController::class, 'index'])->name('list');
    Route::post('', [FaqController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [FaqController::class, 'show'])->name('show');
    Route::put('/update/{code}', [FaqController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [FaqController::class, 'destroy'])->name('delete');
});
