<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEvent\TempleEventController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-event')->as('temple-event.')->group(function () {
    Route::get('', [TempleEventController::class, 'index'])->name('index');
    Route::get('create', [TempleEventController::class, 'create'])->name('create');
    Route::post('', [TempleEventController::class, 'store'])->name('store');
    Route::get('{code}', [TempleEventController::class, 'detail'])->name('detail');
    Route::put('{code}', [TempleEventController::class, 'update'])->name('update');
    Route::get('{code}/delete', [TempleEventController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [TempleEventController::class, 'destroy'])->name('delete');
});
