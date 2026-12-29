<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleMedia\TempleMediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('temple-media')->as('temple-media.')->group(function () {
    Route::post('upload-editor', [TempleMediaController::class, 'uploadEditor'])
        ->middleware('throttle:30,1')
        ->name('upload-editor');
});
