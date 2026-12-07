<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleEvent\TempleEventController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-event')->as('temple-event.')->group(function () {
    Route::get('', [TempleEventController::class, 'index'])->name('index');
    Route::get('create', [TempleEventController::class, 'create'])->name('create');
    Route::post('', [TempleEventController::class, 'store'])->name('store');
    Route::get('{id}', [TempleEventController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [TempleEventController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [TempleEventController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [TempleEventController::class, 'destroy'])->whereNumber('id')->name('delete');
});
