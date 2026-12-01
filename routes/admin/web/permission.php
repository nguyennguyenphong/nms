<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Permission\PermissionController;
use Illuminate\Support\Facades\Route;

Route::prefix('permission')->as('permission.')->group(function () {
    Route::get('', [PermissionController::class, 'index'])->name('list');
    Route::post('', [PermissionController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [PermissionController::class, 'show'])->name('show');
    Route::put('/update/{id}', [PermissionController::class, 'update'])->name('update');
});
