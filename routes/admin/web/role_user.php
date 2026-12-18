<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\RoleUser\RoleUserController;
use Illuminate\Support\Facades\Route;

Route::prefix('role-users')->as('role-user.')->group(function () {
    Route::get('', [RoleUserController::class, 'index'])->middleware('permission:role_users.read')->name('index');
    Route::get('/users/search', [RoleUserController::class, 'searchUsers'])->middleware('permission:role_users.read')->name('users.search');
    Route::get('/create', [RoleUserController::class, 'create'])->middleware('permission:role_users.create')->name('create');
    Route::post('', [RoleUserController::class, 'store'])->middleware('permission:role_users.create')->name('store');
    Route::get('/{id}', [RoleUserController::class, 'show'])->whereNumber('id')->middleware('permission:role_users.read')->name('show');
    Route::get('/{id}/delete', [RoleUserController::class, 'confirmDelete'])->whereNumber('id')->middleware('permission:role_users.delete')->name('confirmDelete');
    Route::put('/{id}', [RoleUserController::class, 'update'])->whereNumber('id')->middleware('permission:role_users.update')->name('update');
    Route::delete('/{id}', [RoleUserController::class, 'destroy'])->whereNumber('id')->middleware('permission:role_users.delete')->name('delete');
});
