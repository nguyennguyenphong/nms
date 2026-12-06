<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\RichEditor\RichEditorUploadController;
use Illuminate\Support\Facades\Route;

Route::prefix('rich-editor')->as('rich-editor.')->group(function () {
    Route::post('upload', RichEditorUploadController::class)->name('upload');
});
