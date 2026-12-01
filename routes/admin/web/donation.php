<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Donation\DonationController;
use Illuminate\Support\Facades\Route;

Route::prefix('donation')->as('donation.')->group(function () {
    Route::get('', [DonationController::class, 'index'])->name('index');
    Route::get('create', [DonationController::class, 'create'])->name('create');
    Route::post('', [DonationController::class, 'store'])->name('store');
    Route::get('template-export/edit', [DonationController::class, 'editTemplate'])->name('edit-template');
    Route::get('{id}', [DonationController::class, 'detail'])->name('detail');
    Route::put('{id}', [DonationController::class, 'update'])->name('update');
    Route::post('{id}/status', [DonationController::class, 'updateStatus'])->name('status');
    Route::get('{id}/export-pdf', [DonationController::class, 'exportPdf'])->name('export-pdf');
    Route::get('{id}/delete', [DonationController::class, 'confirmDelete'])->name('confirmDelete');
    Route::delete('{id}', [DonationController::class, 'destroy'])->name('delete');
});
