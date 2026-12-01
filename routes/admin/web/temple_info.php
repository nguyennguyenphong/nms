<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleInfo\TempleInfoController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-info')->as('temple-info.')->group(function () {

    /**
     * Get data (return ui view)
     */
    Route::get('', [TempleInfoController::class, 'index'])->name('index');

    /**
     * Store data (method POST)
     */
    Route::post('', [TempleInfoController::class, 'store'])->name('store');

    /**
     * Update data (method PUT)
     */
    Route::put('/{code}', [TempleInfoController::class, 'update'])->name('update');
});
