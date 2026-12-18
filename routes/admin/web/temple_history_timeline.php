<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHistoryTimeline\TempleHistoryTimelineController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-history-timeline')->as('temple-history-timeline.')->group(function () {
    Route::get('', [TempleHistoryTimelineController::class, 'index'])->name('index');
    Route::post('', [TempleHistoryTimelineController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [TempleHistoryTimelineController::class, 'show'])->name('show');
    Route::put('/update/{id}', [TempleHistoryTimelineController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [TempleHistoryTimelineController::class, 'destroy'])->name('delete');
});
