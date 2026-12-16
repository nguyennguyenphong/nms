<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionRole\PermissionRoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('permission-roles')->as('permission-role.')->group(function () {
    Route::get('', [PermissionRoleController::class, 'index'])->name('list');
    Route::get('/create', [PermissionRoleController::class, 'create'])->name('create');
    Route::post('', [PermissionRoleController::class, 'store'])->name('store');
    Route::get('/{id}', [PermissionRoleController::class, 'show'])->whereNumber('id')->name('show');
    Route::get('/{id}/delete', [PermissionRoleController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::put('/{id}', [PermissionRoleController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/{id}', [PermissionRoleController::class, 'destroy'])->whereNumber('id')->name('delete');
});
