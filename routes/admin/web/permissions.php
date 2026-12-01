<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Permissions\PermissionsController;
use Illuminate\Support\Facades\Route;

Route::prefix('permissions')->as('permissions.')->group(function () {
    Route::get('', [PermissionsController::class, 'index'])->name('list');
    Route::post('', [PermissionsController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [PermissionsController::class, 'show'])->name('show');
    Route::put('/update/{id}', [PermissionsController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [PermissionsController::class, 'destroy'])->name('delete');
});
