<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\DharmaVoice\DharmaVoiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('dharma-voice')->as('dharma-voice.')->group(function () {
    Route::get('', [DharmaVoiceController::class, 'index'])->name('index');
    Route::get('create', [DharmaVoiceController::class, 'create'])->name('create');
    Route::post('', [DharmaVoiceController::class, 'store'])->name('store');
    Route::get('{id}', [DharmaVoiceController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('{id}', [DharmaVoiceController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('{id}/delete', [DharmaVoiceController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [DharmaVoiceController::class, 'destroy'])->whereNumber('id')->name('delete');
});
