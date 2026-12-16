<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Permission\PermissionController;
use Illuminate\Support\Facades\Route;

Route::prefix('permissions')->as('permission.')->group(function () {
    Route::get('', [PermissionController::class, 'index'])->name('list');
    Route::get('/create', [PermissionController::class, 'create'])->name('create');
    Route::post('', [PermissionController::class, 'store'])->name('store');
    Route::get('/{id}', [PermissionController::class, 'show'])->whereNumber('id')->name('show');
    Route::get('/{id}/delete', [PermissionController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::put('/{id}', [PermissionController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/{id}', [PermissionController::class, 'destroy'])->whereNumber('id')->name('delete');
});
