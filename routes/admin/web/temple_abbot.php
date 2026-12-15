<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAbbot\TempleAbbotController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-abbots')->as('temple-abbot.')->group(function () {
    Route::get('', [TempleAbbotController::class, 'index'])->name('index');
    Route::get('monastics/search', [TempleAbbotController::class, 'searchMonastics'])->name('monastics.search');
    Route::get('create', [TempleAbbotController::class, 'create'])->name('create');
    Route::post('', [TempleAbbotController::class, 'store'])->name('store');
    Route::get('{id}', [TempleAbbotController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [TempleAbbotController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [TempleAbbotController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [TempleAbbotController::class, 'destroy'])->whereNumber('id')->name('delete');
});
