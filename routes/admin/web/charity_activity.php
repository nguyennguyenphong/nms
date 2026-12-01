<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\CharityActivity\CharityActivityController;
use Illuminate\Support\Facades\Route;

Route::prefix('charity-activity')->as('charity-activity.')->group(function () {
    Route::get('', [CharityActivityController::class, 'index'])->name('index');
    Route::get('create', [CharityActivityController::class, 'create'])->name('create');
    Route::post('', [CharityActivityController::class, 'store'])->name('store');
    Route::get('template-export/edit', [CharityActivityController::class, 'editTemplate'])->name('edit-template');
    Route::get('{code}', [CharityActivityController::class, 'detail'])->name('detail');
    Route::get('{code}/edit', [CharityActivityController::class, 'detail'])->name('edit');
    Route::put('{code}', [CharityActivityController::class, 'update'])->name('update');
    Route::post('{code}/status', [CharityActivityController::class, 'updateStatus'])->name('status');
    Route::get('{code}/export-pdf', [CharityActivityController::class, 'exportPdf'])->name('export-pdf');
    Route::get('{code}/delete', [CharityActivityController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [CharityActivityController::class, 'destroy'])->name('delete');
    Route::delete('{code}/destroy', [CharityActivityController::class, 'destroy'])->name('destroy');
});
