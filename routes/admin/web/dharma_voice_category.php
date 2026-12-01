<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\DharmaVoiceCategory\DharmaVoiceCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('dharma-voice-category')->as('dharma-voice-category.')->group(function () {
    Route::get('', [DharmaVoiceCategoryController::class, 'index'])->name('index');
    Route::get('list', [DharmaVoiceCategoryController::class, 'index'])->name('list'); // alias for backward-compatibility
    Route::get('create', [DharmaVoiceCategoryController::class, 'create'])->name('create');
    Route::post('', [DharmaVoiceCategoryController::class, 'store'])->name('store');
    Route::get('{code}', [DharmaVoiceCategoryController::class, 'detail'])->name('detail');
    Route::get('edit/{code}', [DharmaVoiceCategoryController::class, 'detail'])->name('show'); // alias
    Route::put('{code}', [DharmaVoiceCategoryController::class, 'update'])->name('update');
    Route::put('update/{code}', [DharmaVoiceCategoryController::class, 'update']);
    Route::get('{code}/delete', [DharmaVoiceCategoryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::get('delete/{code}', [DharmaVoiceCategoryController::class, 'confirmDelete']);
    Route::delete('{code}', [DharmaVoiceCategoryController::class, 'destroy'])->name('delete');
    Route::delete('delete/{code}', [DharmaVoiceCategoryController::class, 'destroy']);
});
