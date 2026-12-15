<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Buddhist\BuddhistController;
use Illuminate\Support\Facades\Route;

Route::prefix('buddhists')->as('buddhist.')->group(function () {
    Route::get('', [BuddhistController::class, 'index'])->name('index');
    Route::get('/users/search', [BuddhistController::class, 'searchUsers'])->name('users.search');
    Route::get('/create', [BuddhistController::class, 'create'])->name('create');
    Route::post('', [BuddhistController::class, 'store'])->name('store');
    Route::get('/{id}', [BuddhistController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('/{id}', [BuddhistController::class, 'update'])->whereNumber('id')->name('update');
    Route::post('/{id}/export-refuge-card', [BuddhistController::class, 'exportRefugeCard'])->whereNumber('id')->name('exportRefugeCard');
    Route::get('/{id}/delete', [BuddhistController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('/{id}', [BuddhistController::class, 'destroy'])->whereNumber('id')->name('delete');
});
