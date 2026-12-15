<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\TempleRule\TempleRuleController;
use Illuminate\Support\Facades\Route;

Route::prefix('')->as('rules.')->group(function () {

    Route::get('/temple-rule', [TempleRuleController::class, 'index'])->name('index');

    Route::post('/temple-rule', [TempleRuleController::class, 'store'])->name('store');

    Route::put('/{id}/temple-rule', [TempleRuleController::class, 'update'])
        ->whereNumber('id')
        ->name('update');
});
