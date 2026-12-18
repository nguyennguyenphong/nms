<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\PermissionModel\PermissionModelController;
use Illuminate\Support\Facades\Route;

Route::prefix('permission-model')->as('permission-model.')->group(function () {
    Route::get('', [PermissionModelController::class, 'index'])->name('index');
    Route::post('', [PermissionModelController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [PermissionModelController::class, 'show'])->name('show');
    Route::put('/update/{id}', [PermissionModelController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [PermissionModelController::class, 'destroy'])->name('delete');
});
