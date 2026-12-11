<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\CharityActivity\CharityActivityController;
use Illuminate\Support\Facades\Route;

Route::prefix('charity-activity')->as('charity-activity.')->group(function () {
    Route::get('', [CharityActivityController::class, 'index'])->name('index');
    Route::get('create', [CharityActivityController::class, 'create'])->name('create');
    Route::post('', [CharityActivityController::class, 'store'])->name('store');
    Route::get('template-export/edit', [CharityActivityController::class, 'editTemplate'])->name('edit-template');
    Route::get('{id}', [CharityActivityController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::get('{id}/edit', [CharityActivityController::class, 'detail'])->whereNumber('id')->name('edit');
    Route::put('{id}', [CharityActivityController::class, 'update'])->whereNumber('id')->name('update');
    Route::post('{id}/status', [CharityActivityController::class, 'updateStatus'])->whereNumber('id')->name('status');
    Route::get('{id}/export-pdf', [CharityActivityController::class, 'exportPdf'])->whereNumber('id')->name('export-pdf');
    Route::get('{id}/delete', [CharityActivityController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('{id}', [CharityActivityController::class, 'destroy'])->whereNumber('id')->name('delete');
    Route::delete('{id}/destroy', [CharityActivityController::class, 'destroy'])->whereNumber('id')->name('destroy');
});
