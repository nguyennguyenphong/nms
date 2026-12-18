<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionRole\PermissionRoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('permission-roles')->as('permission-role.')->group(function () {
    Route::get('', [PermissionRoleController::class, 'index'])->middleware('permission:permission_roles.read')->name('index');
    Route::get('/permissions/search', [PermissionRoleController::class, 'searchPermissions'])->middleware('permission:permission_roles.read')->name('permissions.search');
    Route::get('/create', [PermissionRoleController::class, 'create'])->middleware('permission:permission_roles.create')->name('create');
    Route::post('', [PermissionRoleController::class, 'store'])->middleware('permission:permission_roles.create')->name('store');
    Route::get('/{id}', [PermissionRoleController::class, 'show'])->whereNumber('id')->middleware('permission:permission_roles.read')->name('show');
    Route::get('/{id}/delete', [PermissionRoleController::class, 'confirmDelete'])->whereNumber('id')->middleware('permission:permission_roles.delete')->name('confirmDelete');
    Route::put('/{id}', [PermissionRoleController::class, 'update'])->whereNumber('id')->middleware('permission:permission_roles.update')->name('update');
    Route::delete('/{id}', [PermissionRoleController::class, 'destroy'])->whereNumber('id')->middleware('permission:permission_roles.delete')->name('delete');
});
