<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionRole\PermissionRoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('permission-role')->as('permission-role.')->group(function () {
    Route::get('', [PermissionRoleController::class, 'index'])->name('list');
    Route::post('', [PermissionRoleController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [PermissionRoleController::class, 'show'])->name('show');
    Route::put('/update/{id}', [PermissionRoleController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [PermissionRoleController::class, 'destroy'])->name('delete');
});
