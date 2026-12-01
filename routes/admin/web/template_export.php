<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TemplateExport\TemplateExportController;
use Illuminate\Support\Facades\Route;

Route::prefix('template-export')->as('template-export.')->group(function () {
    Route::get('/', [TemplateExportController::class, 'index'])->name('list');
    Route::get('/create', [TemplateExportController::class, 'create'])->name('create');
    Route::post('', [TemplateExportController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [TemplateExportController::class, 'show'])->name('show');
    Route::get('/delete/{code}', [TemplateExportController::class, 'confirmDelete'])->name('confirmDelete');
    Route::put('/update/{code}', [TemplateExportController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [TemplateExportController::class, 'destroy'])->name('delete');
});
