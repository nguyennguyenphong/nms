<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->as('user.')->group(function () {
    Route::get('', [UserController::class, 'index'])->middleware('permission:users.read')->name('index');
    Route::get('/create', [UserController::class, 'create'])->middleware('permission:users.create')->name('create');
    Route::post('', [UserController::class, 'store'])->middleware('permission:users.create')->name('store');
    Route::get('/{id}', [UserController::class, 'show'])->whereNumber('id')->middleware('permission:users.read')->name('show');
    Route::get('/{id}/delete', [UserController::class, 'confirmDelete'])->whereNumber('id')->middleware('permission:users.delete')->name('confirmDelete');
    Route::put('/{id}', [UserController::class, 'update'])->whereNumber('id')->middleware('permission:users.update')->name('update');
    Route::delete('/{id}', [UserController::class, 'destroy'])->whereNumber('id')->middleware('permission:users.delete')->name('delete');

    Route::post('/{id}/lock', [UserController::class, 'lockUser'])->whereNumber('id')->middleware('permission:users.update')->name('lock');
    Route::post('/{id}/reset-password', [UserController::class, 'resetPassword'])->whereNumber('id')->middleware('permission:users.update')->name('resetPassword');
});
