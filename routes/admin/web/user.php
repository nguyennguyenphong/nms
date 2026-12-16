<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\User\RolePermissionController;
use App\Modules\Admin\Presentation\Http\Controllers\Website\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->as('user.')->group(function () {
    // User CRUD
    Route::get('', [UserController::class, 'index'])->name('list');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('', [UserController::class, 'store'])->name('store');
    Route::get('/{id}', [UserController::class, 'show'])->whereNumber('id')->name('show');
    Route::get('/{id}/delete', [UserController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::put('/{id}', [UserController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/{id}', [UserController::class, 'destroy'])->whereNumber('id')->name('delete');

    Route::post('/{id}/lock', [UserController::class, 'lockUser'])->whereNumber('id')->name('lock');
    Route::post('/{id}/reset-password', [UserController::class, 'resetPassword'])->whereNumber('id')->name('resetPassword');

    // Role & Permission Management Flow
    Route::get('gant/permission', [RolePermissionController::class, 'gant'])->name('gant');
    Route::post('gant/permission', [RolePermissionController::class, 'storePermissions'])->name('permission.role.store');
    Route::get('roles/{role}/permissions', [RolePermissionController::class, 'getPermissions'])->name('roles.permissions');
    Route::get('users/{user}/role', [RolePermissionController::class, 'getUserRole'])->name('users.role');
    Route::post('assign/users/role', [RolePermissionController::class, 'assignRole'])->name('assign.users.role');
});
