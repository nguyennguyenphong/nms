<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\User\RolePermissionController;
use App\Modules\Admin\Presentation\Http\Controllers\Website\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->as('user.')->group(function () {
    // User CRUD
    Route::get('', [UserController::class, 'index'])->middleware('permission:users.read')->name('list');
    Route::get('/create', [UserController::class, 'create'])->middleware('permission:users.create')->name('create');
    Route::post('', [UserController::class, 'store'])->middleware('permission:users.create')->name('store');
    Route::get('/{id}', [UserController::class, 'show'])->whereNumber('id')->middleware('permission:users.read')->name('show');
    Route::get('/{id}/delete', [UserController::class, 'confirmDelete'])->whereNumber('id')->middleware('permission:users.delete')->name('confirmDelete');
    Route::put('/{id}', [UserController::class, 'update'])->whereNumber('id')->middleware('permission:users.update')->name('update');
    Route::delete('/{id}', [UserController::class, 'destroy'])->whereNumber('id')->middleware('permission:users.delete')->name('delete');

    Route::post('/{id}/lock', [UserController::class, 'lockUser'])->whereNumber('id')->middleware('permission:users.update')->name('lock');
    Route::post('/{id}/reset-password', [UserController::class, 'resetPassword'])->whereNumber('id')->middleware('permission:users.update')->name('resetPassword');

    // Legacy Role & Permission Management Flow
    Route::get('gant/permission', [RolePermissionController::class, 'gant'])->middleware('permission:permission_roles.read')->name('gant');
    Route::post('gant/permission', [RolePermissionController::class, 'storePermissions'])->middleware('permission:permission_roles.update')->name('permission.role.store');
    Route::get('roles/{role}/permissions', [RolePermissionController::class, 'getPermissions'])->middleware('permission:permission_roles.read')->name('roles.permissions');
    Route::get('users/{user}/role', [RolePermissionController::class, 'getUserRole'])->middleware('permission:role_users.read')->name('users.role');
    Route::post('assign/users/role', [RolePermissionController::class, 'assignRole'])->middleware('permission:role_users.update')->name('assign.users.role');
});
