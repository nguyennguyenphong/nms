<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleScripture\TempleScriptureController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-scripture')->as('temple-scripture.')->group(function () {
    Route::get('', [TempleScriptureController::class, 'index'])->name('index');
    Route::get('create', [TempleScriptureController::class, 'create'])->name('create');
    Route::post('', [TempleScriptureController::class, 'store'])->name('store');
    Route::get('{code}', [TempleScriptureController::class, 'detail'])->name('detail');
    Route::put('{code}', [TempleScriptureController::class, 'update'])->name('update');
    Route::get('{code}/delete', [TempleScriptureController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [TempleScriptureController::class, 'destroy'])->name('delete');
});

