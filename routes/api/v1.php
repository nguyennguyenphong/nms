<?php

declare(strict_types=1);

use App\Modules\User\Presentation\Http\Controllers\Api\UserAnnouncementApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('announcements')->group(function (): void {
    Route::get('', [UserAnnouncementApiController::class, 'publicFeed'])
        ->middleware('throttle:60,1')
        ->name('api.v1.announcements.public');
});

Route::prefix('me/notifications')
    ->middleware(['web', 'auth:web,admin', 'throttle:60,1'])
    ->group(function (): void {
        Route::get('', [UserAnnouncementApiController::class, 'inbox'])
            ->name('api.v1.me.notifications.index');
        Route::get('/unread-count', [UserAnnouncementApiController::class, 'unreadCount'])
            ->name('api.v1.me.notifications.unreadCount');
        Route::post('/read-all', [UserAnnouncementApiController::class, 'markAllRead'])
            ->name('api.v1.me.notifications.readAll');
        Route::post('/{id}/read', [UserAnnouncementApiController::class, 'markRead'])
            ->whereNumber('id')
            ->name('api.v1.me.notifications.read');
        Route::post('/{id}/dismiss', [UserAnnouncementApiController::class, 'dismiss'])
            ->whereNumber('id')
            ->name('api.v1.me.notifications.dismiss');
    });
