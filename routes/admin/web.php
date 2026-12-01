<?php

use App\Modules\Admin\Presentation\Http\Controllers\Website\Account\PermissionSystemController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('admin.prefix', 'admin'))
    ->as('admin.')
    ->middleware([
        'web',
        'throttle:60,1',
    ])
    ->group(function () {
        require __DIR__.'/web/auth.php';

        Route::middleware(['auth:admin'])->group(function () {
            $routeFiles = glob(__DIR__.'/web/*.php');
            foreach ($routeFiles as $filePath) {
                if (basename($filePath) !== 'auth.php') {
                    require $filePath;
                }
            }

            Route::get('/ping', function () {
                return response()->json(['status' => 'active', 'timestamp' => time()]);
            })->name('ping');

            Route::post('/system/permissions/sync', [PermissionSystemController::class, 'sync'])
                ->name('system.permissions.sync')
                ->middleware(['can:sync-permissions']);
        });
    });

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
