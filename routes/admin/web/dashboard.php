<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('')->as('dashboard.')->group(function () {
    // Dashboard Index
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');
    Route::get('/dashboard.html', [DashboardController::class, 'index'])->name('html');
});
