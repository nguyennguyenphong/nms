<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionModel\PermissionModelController;
use Illuminate\Support\Facades\Route;

Route::prefix('permission-model')->as('permission-model.')->group(function () {
    Route::get('', [PermissionModelController::class, 'index'])->name('list');
    Route::post('', [PermissionModelController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [PermissionModelController::class, 'show'])->name('show');
    Route::put('/update/{code}', [PermissionModelController::class, 'update'])->name('update');
    Route::delete('/delete/{code}', [PermissionModelController::class, 'destroy'])->name('delete');
});
