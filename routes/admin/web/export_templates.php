<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\ExportTemplates\ExportTemplatesController;
use Illuminate\Support\Facades\Route;

Route::prefix('export-templates')->as('export-templates.')->group(function () {
    Route::get('', [ExportTemplatesController::class, 'index'])
        ->middleware('permission:export_templates.read')
        ->name('index');
    Route::get('/create', [ExportTemplatesController::class, 'create'])
        ->middleware('permission:export_templates.create')
        ->name('create');
    Route::post('', [ExportTemplatesController::class, 'store'])
        ->middleware('permission:export_templates.create')
        ->name('store');
    Route::get('/{id}', [ExportTemplatesController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:export_templates.read')
        ->name('show');
    Route::get('/{id}/delete', [ExportTemplatesController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:export_templates.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [ExportTemplatesController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:export_templates.update')
        ->name('update');
    Route::delete('/{id}', [ExportTemplatesController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:export_templates.delete')
        ->name('destroy');
});
