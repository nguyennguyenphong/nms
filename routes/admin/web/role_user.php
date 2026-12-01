<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\RoleUser\RoleUserController;
use Illuminate\Support\Facades\Route;

Route::prefix('role-user')->as('role-user.')->group(function () {
    Route::get('', [RoleUserController::class, 'index'])->name('list');
    Route::post('', [RoleUserController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [RoleUserController::class, 'show'])->name('show');
    Route::put('/update/{id}', [RoleUserController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [RoleUserController::class, 'destroy'])->name('delete');
});
