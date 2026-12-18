<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Permission\PermissionController;
use Illuminate\Support\Facades\Route;

Route::prefix('permissions')->as('permission.')->group(function () {
    Route::get('', [PermissionController::class, 'index'])->middleware('permission:permissions.read')->name('index');
    Route::get('/create', [PermissionController::class, 'create'])->middleware('permission:permissions.create')->name('create');
    Route::post('', [PermissionController::class, 'store'])->middleware('permission:permissions.create')->name('store');
    Route::get('/{id}', [PermissionController::class, 'show'])->whereNumber('id')->middleware('permission:permissions.read')->name('show');
    Route::get('/{id}/delete', [PermissionController::class, 'confirmDelete'])->whereNumber('id')->middleware('permission:permissions.delete')->name('confirmDelete');
    Route::put('/{id}', [PermissionController::class, 'update'])->whereNumber('id')->middleware('permission:permissions.update')->name('update');
    Route::delete('/{id}', [PermissionController::class, 'destroy'])->whereNumber('id')->middleware('permission:permissions.delete')->name('delete');
});
