<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Page\PageController;
use Illuminate\Support\Facades\Route;

Route::prefix('page')->as('page.')->group(function () {
    Route::get('', [PageController::class, 'index'])->name('list');
    Route::post('', [PageController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [PageController::class, 'show'])->name('show');
    Route::put('/update/{id}', [PageController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [PageController::class, 'destroy'])->name('delete');
});
