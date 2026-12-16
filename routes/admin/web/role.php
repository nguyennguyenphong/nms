<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Role\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('roles')->as('role.')->group(function () {
    Route::get('', [RoleController::class, 'index'])->name('list');
    Route::get('/create', [RoleController::class, 'create'])->name('create');
    Route::post('', [RoleController::class, 'store'])->name('store');
    Route::get('/{id}', [RoleController::class, 'show'])->whereNumber('id')->name('show');
    Route::get('/{id}/delete', [RoleController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::put('/{id}', [RoleController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/{id}', [RoleController::class, 'destroy'])->whereNumber('id')->name('delete');
});
