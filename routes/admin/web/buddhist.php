<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Buddhist\BuddhistController;
use Illuminate\Support\Facades\Route;

$idRoute = '/{id}';

Route::prefix('buddhists')->as('buddhist.')->group(function () use ($idRoute) {
    Route::get('', [BuddhistController::class, 'index'])->name('index');
    Route::get('/users/search', [BuddhistController::class, 'searchUsers'])->name('users.search');
    Route::get('/create', [BuddhistController::class, 'create'])->name('create');
    Route::post('', [BuddhistController::class, 'store'])->name('store');

    Route::get($idRoute, [BuddhistController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put($idRoute, [BuddhistController::class, 'update'])->whereNumber('id')->name('update');
    Route::match(['get', 'post'], $idRoute . '/export-refuge-card', [BuddhistController::class, 'exportRefugeCard'])->whereNumber('id')->name('exportRefugeCard');
    Route::get($idRoute . '/delete', [BuddhistController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete($idRoute, [BuddhistController::class, 'destroy'])->whereNumber('id')->name('delete');
});
