<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\RoleMenuPermissions\RoleMenuPermissionsController;
use Illuminate\Support\Facades\Route;

Route::prefix('role-menu-permissions')->as('role-menu-permissions.')->group(function () {
    Route::get('', [RoleMenuPermissionsController::class, 'index'])
        ->middleware('permission:role_menu_permissions.read')
        ->name('index');
    Route::get('/create', [RoleMenuPermissionsController::class, 'create'])
        ->middleware('permission:role_menu_permissions.create')
        ->name('create');
    Route::post('', [RoleMenuPermissionsController::class, 'store'])
        ->middleware('permission:role_menu_permissions.create')
        ->name('store');
    Route::get('/{id}', [RoleMenuPermissionsController::class, 'show'])
        ->whereNumber('id')
        ->middleware('permission:role_menu_permissions.read')
        ->name('show');
    Route::get('/{id}/delete', [RoleMenuPermissionsController::class, 'confirmDelete'])
        ->whereNumber('id')
        ->middleware('permission:role_menu_permissions.delete')
        ->name('confirmDelete');
    Route::put('/{id}', [RoleMenuPermissionsController::class, 'update'])
        ->whereNumber('id')
        ->middleware('permission:role_menu_permissions.update')
        ->name('update');
    Route::delete('/{id}', [RoleMenuPermissionsController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('permission:role_menu_permissions.delete')
        ->name('destroy');
});
