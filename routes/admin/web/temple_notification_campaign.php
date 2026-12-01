<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleNotificationCampaign\TempleNotificationCampaignController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-notification-campaign')->as('temple-notification-campaign.')->group(function () {
    Route::get('', [TempleNotificationCampaignController::class, 'index'])->name('index');
    Route::get('create', [TempleNotificationCampaignController::class, 'create'])->name('create');
    Route::post('', [TempleNotificationCampaignController::class, 'store'])->name('store');
    Route::get('{code}', [TempleNotificationCampaignController::class, 'detail'])->name('detail');
});
