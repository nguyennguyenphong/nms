<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleWebAnnouncements\TempleWebAnnouncementsController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-web-announcements')->as('temple-web-announcements.')->group(function () {
    Route::get('', [TempleWebAnnouncementsController::class, 'index'])
        ->middleware('permission:temple_web_announcements.read')
        ->name('index');
    Route::get('/create', [TempleWebAnnouncementsController::class, 'create'])
        ->middleware('permission:temple_web_announcements.create')
        ->name('create');
    Route::get('/audience-options', [TempleWebAnnouncementsController::class, 'audienceOptions'])
        ->middleware(['permission:temple_web_announcements.read', 'throttle:60,1'])
        ->name('audienceOptions');
    Route::post('', [TempleWebAnnouncementsController::class, 'store'])
        ->middleware('permission:temple_web_announcements.create')
        ->name('store');
    Route::get('/{id}', [TempleWebAnnouncementsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:temple_web_announcements.read')
        ->name('show');
    Route::get('/{id}/delete', [TempleWebAnnouncementsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:temple_web_announcements.delete')
        ->name('confirmDelete');
    Route::post('/{id}/dispatch', [TempleWebAnnouncementsController::class, 'dispatch'])
        ->whereNumber('id')
        ->middleware('permission:temple_web_announcements.update')
        ->name('dispatch');
    Route::put('/{id}', [TempleWebAnnouncementsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:temple_web_announcements.update')
        ->name('update');
    Route::delete('/{id}', [TempleWebAnnouncementsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:temple_web_announcements.delete')
        ->name('destroy');
});
