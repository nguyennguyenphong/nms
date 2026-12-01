<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Role\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('role')->as('role.')->group(function () {
    Route::get('', [RoleController::class, 'index'])->name('list');
    Route::post('', [RoleController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [RoleController::class, 'show'])->name('show');
    Route::put('/update/{id}', [RoleController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [RoleController::class, 'destroy'])->name('delete');
});
