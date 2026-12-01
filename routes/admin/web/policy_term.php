<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PolicyTerm\PolicyTermController;
use Illuminate\Support\Facades\Route;

Route::prefix('policy-term')->as('policy-term.')->group(function () {
    Route::get('/{code?}', [PolicyTermController::class, 'index'])->name('index');
    Route::post('/update/{code}', [PolicyTermController::class, 'update'])->name('update');
});
