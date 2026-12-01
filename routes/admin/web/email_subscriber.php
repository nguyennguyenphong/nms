<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\EmailSubscriber\EmailSubscriberController;
use Illuminate\Support\Facades\Route;

Route::prefix('email-subscriber')->as('email-subscriber.')->group(function () {
    Route::get('', [EmailSubscriberController::class, 'index'])->name('index');
    Route::get('/create', [EmailSubscriberController::class, 'create'])->name('create');
    Route::post('/create', [EmailSubscriberController::class, 'store'])->name('store');
    Route::get('/edit/{code}', [EmailSubscriberController::class, 'edit'])->name('edit');
    Route::put('/edit/{code}', [EmailSubscriberController::class, 'update'])->name('update');
    Route::get('/delete/{code}', [EmailSubscriberController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('/detail/{code}', [EmailSubscriberController::class, 'destroy'])->name('delete');
});
