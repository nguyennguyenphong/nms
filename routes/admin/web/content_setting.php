<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\ContentSetting\ContentSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('content-setting')->as('content-setting.')->group(function () {
    Route::get('', [ContentSettingController::class, 'index'])->name('index');
    Route::post('', [ContentSettingController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ContentSettingController::class, 'show'])->name('show');
    Route::put('/update/{id}', [ContentSettingController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ContentSettingController::class, 'destroy'])->name('delete');
});
