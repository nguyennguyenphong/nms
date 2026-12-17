<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Setting\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('setting')->as('setting.')->group(function () {
    Route::get('', [SettingController::class, 'index'])
        ->middleware('permission:settings.read')
        ->name('index');
    Route::get('/create', [SettingController::class, 'create'])
        ->middleware('permission:settings.create')
        ->name('create');
    Route::post('', [SettingController::class, 'store'])
        ->middleware('permission:settings.create')
        ->name('store');
    Route::get('/{id}', [SettingController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:settings.read')
        ->name('show');
    Route::get('/{id}/delete', [SettingController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:settings.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [SettingController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:settings.update')
        ->name('update');
    Route::delete('/{id}', [SettingController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:settings.delete')
        ->name('delete');
});
