<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\DharmaVoiceCategory\DharmaVoiceCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('dharma-voice-category')->as('dharma-voice-category.')->group(function () {
    Route::get('', [DharmaVoiceCategoryController::class, 'index'])->name('index');
    Route::get('list', [DharmaVoiceCategoryController::class, 'index'])->name('list'); // alias for backward-compatibility
    Route::get('create', [DharmaVoiceCategoryController::class, 'create'])->name('create');
    Route::post('', [DharmaVoiceCategoryController::class, 'store'])->name('store');
    Route::get('{id}', [DharmaVoiceCategoryController::class, 'detail'])->name('detail');
    Route::get('edit/{id}', [DharmaVoiceCategoryController::class, 'detail'])->name('show'); // alias
    Route::put('{id}', [DharmaVoiceCategoryController::class, 'update'])->name('update');
    Route::put('update/{id}', [DharmaVoiceCategoryController::class, 'update']);
    Route::get('{id}/delete', [DharmaVoiceCategoryController::class, 'confirmDelete'])->name('confirmDelete');
    Route::get('delete/{id}', [DharmaVoiceCategoryController::class, 'confirmDelete']);
    Route::delete('{id}', [DharmaVoiceCategoryController::class, 'destroy'])->name('delete');
    Route::delete('delete/{id}', [DharmaVoiceCategoryController::class, 'destroy']);
});
