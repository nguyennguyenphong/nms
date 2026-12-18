<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Role\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('roles')->as('role.')->group(function () {
    Route::get('', [RoleController::class, 'index'])->middleware('permission:roles.read')->name('index');
    Route::get('/create', [RoleController::class, 'create'])->middleware('permission:roles.create')->name('create');
    Route::post('', [RoleController::class, 'store'])->middleware('permission:roles.create')->name('store');
    Route::get('/{id}', [RoleController::class, 'show'])->whereNumber('id')->middleware('permission:roles.read')->name('show');
    Route::get('/{id}/delete', [RoleController::class, 'confirmDelete'])->whereNumber('id')->middleware('permission:roles.delete')->name('confirmDelete');
    Route::put('/{id}', [RoleController::class, 'update'])->whereNumber('id')->middleware('permission:roles.update')->name('update');
    Route::delete('/{id}', [RoleController::class, 'destroy'])->whereNumber('id')->middleware('permission:roles.delete')->name('delete');
});
