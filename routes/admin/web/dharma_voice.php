<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\DharmaVoice\DharmaVoiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('dharma-voice')->as('dharma-voice.')->group(function () {
    Route::get('', [DharmaVoiceController::class, 'index'])->name('index');
    Route::get('list', [DharmaVoiceController::class, 'index'])->name('list'); // alias for backward-compatibility
    Route::get('create', [DharmaVoiceController::class, 'create'])->name('create');
    Route::post('', [DharmaVoiceController::class, 'store'])->name('store');
    Route::post('store', [DharmaVoiceController::class, 'store']);
    Route::get('{code}', [DharmaVoiceController::class, 'detail'])->name('detail');
    Route::get('edit/{code}', [DharmaVoiceController::class, 'detail'])->name('show'); // alias
    Route::get('review/{code}', [DharmaVoiceController::class, 'detail'])->name('review'); // alias
    Route::put('{code}', [DharmaVoiceController::class, 'update'])->name('update');
    Route::put('update/{code}', [DharmaVoiceController::class, 'update']);
    Route::get('{code}/delete', [DharmaVoiceController::class, 'confirmDelete'])->name('confirmDelete');
    Route::get('delete/{code}', [DharmaVoiceController::class, 'confirmDelete']);
    Route::delete('{code}', [DharmaVoiceController::class, 'destroy'])->name('delete');
    Route::delete('delete/{code}', [DharmaVoiceController::class, 'destroy']);
});
