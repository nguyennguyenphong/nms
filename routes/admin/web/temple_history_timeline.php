<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleHistoryTimeline\TempleHistoryTimelineController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-history-timeline')->as('temple-history-timeline.')->group(function () {
    Route::get('', [TempleHistoryTimelineController::class, 'index'])->name('list');
    Route::post('', [TempleHistoryTimelineController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [TempleHistoryTimelineController::class, 'show'])->name('show');
    Route::put('/update/{code}', [TempleHistoryTimelineController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [TempleHistoryTimelineController::class, 'destroy'])->name('delete');
});
