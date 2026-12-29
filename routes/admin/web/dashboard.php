<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('')->as('dashboard.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');
});
