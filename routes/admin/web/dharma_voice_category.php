<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\DharmaVoiceCategory\DharmaVoiceCategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('dharma-voice-category')->as('dharma-voice-category.')->group(function () {
    Route::get('', [DharmaVoiceCategoryController::class, 'index'])->name('index');
    Route::get('create', [DharmaVoiceCategoryController::class, 'create'])->name('create');
    Route::post('', [DharmaVoiceCategoryController::class, 'store'])->name('store');
    Route::get('{id}', [DharmaVoiceCategoryController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [DharmaVoiceCategoryController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [DharmaVoiceCategoryController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [DharmaVoiceCategoryController::class, 'destroy'])->whereNumber('id')->name('delete');
});
