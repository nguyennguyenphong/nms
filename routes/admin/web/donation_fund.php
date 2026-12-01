<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\DonationFund\DonationFundController;
use Illuminate\Support\Facades\Route;

Route::prefix('donation-fund')->as('donation-fund.')->group(function () {
    Route::get('', [DonationFundController::class, 'index'])->name('index');
    Route::get('create', [DonationFundController::class, 'create'])->name('create');
    Route::post('', [DonationFundController::class, 'store'])->name('store');
    Route::get('{id}', [DonationFundController::class, 'detail'])->name('detail');
    Route::put('{id}', [DonationFundController::class, 'update'])->name('update');
    Route::get('{id}/delete', [DonationFundController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{id}', [DonationFundController::class, 'destroy'])->name('delete');
});
