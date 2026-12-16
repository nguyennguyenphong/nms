<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\EmailSubscriber\EmailSubscriberController;
use Illuminate\Support\Facades\Route;

Route::prefix('email-subscriber')->as('email-subscriber.')->group(function () {
    Route::get('', [EmailSubscriberController::class, 'index'])->name('index');
    Route::get('/users/search', [EmailSubscriberController::class, 'searchUsers'])->name('users.search');
    Route::get('/buddhists/search', [EmailSubscriberController::class, 'searchBuddhists'])->name('buddhists.search');
    Route::get('/create', [EmailSubscriberController::class, 'create'])->name('create');
    Route::post('', [EmailSubscriberController::class, 'store'])->name('store');
    Route::get('/{id}', [EmailSubscriberController::class, 'detail'])->whereNumber('id')->name('detail');
    Route::put('/{id}', [EmailSubscriberController::class, 'update'])->whereNumber('id')->name('update');
    Route::get('/{id}/preview-digest', [EmailSubscriberController::class, 'previewDigest'])->whereNumber('id')->name('previewDigest');
    Route::post('/{id}/send-digest', [EmailSubscriberController::class, 'sendDigest'])->whereNumber('id')->name('sendDigest');
    Route::get('/{id}/delete', [EmailSubscriberController::class, 'confirmDelete'])->whereNumber('id')->name('confirmDelete');
    Route::delete('/{id}', [EmailSubscriberController::class, 'destroy'])->whereNumber('id')->name('delete');
});
