<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleAbbot\TempleAbbotController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-abbots')->as('temple-abbot.')->group(function () {

    // GET LIST UI
    Route::get('', [TempleAbbotController::class, 'index'])->name('index');

    // SEARCH MONASTICS FOR LINKED ACCOUNT COMBOBOX
    Route::get('/monastics/search', [TempleAbbotController::class, 'searchMonastics'])->name('monastics.search');

    // CREATE UI
    Route::get('/create', [TempleAbbotController::class, 'create'])->name('create');

    // CREATE LOGIC
    Route::post('/store', [TempleAbbotController::class, 'store'])->name('store');

    // EDIT UI
    Route::get('{id}/update', [TempleAbbotController::class, 'edit'])->name('edit');

    // UPDATE LOGIC
    Route::put('{id}/update', [TempleAbbotController::class, 'update'])->name('update');

    // CONFIRM DELETE UI
    Route::get('{id}/delete', [TempleAbbotController::class, 'confirmDelete'])->name('confirmDelete');

    // DELETE LOGIC
    Route::delete('{id}/detail', [TempleAbbotController::class, 'destroy'])->name('delete');

    // EXPORT PDF LOGIC
    Route::get('{id}/export-pdf', [TempleAbbotController::class, 'exportPdf'])->name('export-pdf');
    Route::get('/template-export/edit', [TempleAbbotController::class, 'editTemplate'])->name('edit-template');
});
