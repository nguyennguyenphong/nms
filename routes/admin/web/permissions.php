<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Permissions\PermissionsController;
use Illuminate\Support\Facades\Route;

Route::prefix('permissions')->as('permissions.')->group(function () {
    Route::get('', [PermissionsController::class, 'index'])->name('list');
    Route::post('', [PermissionsController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [PermissionsController::class, 'show'])->name('show');
    Route::put('/update/{code}', [PermissionsController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [PermissionsController::class, 'destroy'])->name('delete');
});
