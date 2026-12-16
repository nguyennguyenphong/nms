<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\RoleUser\RoleUserController;
use Illuminate\Support\Facades\Route;

Route::prefix('role-users')->as('role-user.')->group(function () {
    Route::get('', [RoleUserController::class, 'index'])->name('list');
    Route::get('/create', [RoleUserController::class, 'create'])->name('create');
    Route::post('', [RoleUserController::class, 'store'])->name('store');
    Route::get('/{id}', [RoleUserController::class, 'show'])->whereNumber('id')->name('show');
    Route::get('/{id}/delete', [RoleUserController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::put('/{id}', [RoleUserController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/{id}', [RoleUserController::class, 'destroy'])->whereNumber('id')->name('delete');
});
