<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\DonationFund\DonationFundController;
use Illuminate\Support\Facades\Route;

Route::prefix('donation-fund')->as('donation-fund.')->group(function () {
    Route::get('', [DonationFundController::class, 'index'])->name('index');
    Route::get('create', [DonationFundController::class, 'create'])->name('create');
    Route::post('', [DonationFundController::class, 'store'])->name('store');
    Route::get('{code}', [DonationFundController::class, 'detail'])->name('detail');
    Route::put('{code}', [DonationFundController::class, 'update'])->name('update');
    Route::get('{code}/delete', [DonationFundController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{code}', [DonationFundController::class, 'destroy'])->name('delete');
});
