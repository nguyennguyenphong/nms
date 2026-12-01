<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Setting\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('setting')->as('setting.')->group(function () {
    Route::get('/{section?}', [SettingController::class, 'index'])->name('index');
    Route::post('/save/{section}', [SettingController::class, 'saveBatch'])->name('save-batch');
});
