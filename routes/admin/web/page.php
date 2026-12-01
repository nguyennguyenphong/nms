<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Page\PageController;
use Illuminate\Support\Facades\Route;

Route::prefix('page')->as('page.')->group(function () {
    Route::get('', [PageController::class, 'index'])->name('list');
    Route::post('', [PageController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [PageController::class, 'show'])->name('show');
    Route::put('/update/{code}', [PageController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [PageController::class, 'destroy'])->name('delete');
});
