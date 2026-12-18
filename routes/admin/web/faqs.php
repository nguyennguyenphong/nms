<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Faqs\FaqsController;
use Illuminate\Support\Facades\Route;

Route::prefix('faqs')->as('faqs.')->group(function () {
    Route::get('', [FaqsController::class, 'index'])
        ->middleware('permission:faqs.read')
        ->name('index');
    Route::get('/create', [FaqsController::class, 'create'])
        ->middleware('permission:faqs.create')
        ->name('create');
    Route::post('', [FaqsController::class, 'store'])
        ->middleware('permission:faqs.create')
        ->name('store');
    Route::get('/{id}', [FaqsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:faqs.read')
        ->name('show');
    Route::get('/{id}/delete', [FaqsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:faqs.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [FaqsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:faqs.update')
        ->name('update');
    Route::delete('/{id}', [FaqsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:faqs.delete')
        ->name('destroy');
});
