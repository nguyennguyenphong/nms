<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\User\RolePermissionController;
use App\Modules\Admin\Presentation\Http\Controllers\Website\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->as('user.')->group(function () {
    // User CRUD
    Route::get('', [UserController::class, 'index'])->name('list');
    Route::get('create', [UserController::class, 'create'])->name('create');
    Route::post('', [UserController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [UserController::class, 'show'])->name('show');
    Route::get('{code}/delete', [UserController::class, 'confirmDelete'])->name('confirmDelete');
    Route::put('/update/{code}', [UserController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [UserController::class, 'destroy'])->name('delete');

    Route::post('/lock/{code}', [UserController::class, 'lockUser'])->name('lock');

    // Role & Permission Management Flow
    Route::get('gant/permission', [RolePermissionController::class, 'gant'])->name('gant');
    Route::post('gant/permission', [RolePermissionController::class, 'storePermissions'])->name('permission.role.store');
    Route::get('roles/{role}/permissions', [RolePermissionController::class, 'getPermissions'])->name('roles.permissions');
    Route::get('users/{user}/role', [RolePermissionController::class, 'getUserRole'])->name('users.role');
    Route::post('assign/users/role', [RolePermissionController::class, 'assignRole'])->name('assign.users.role');
});
