<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Modules\Admin\Application\Commands\SyncPermissions;
use App\Modules\Admin\Infrastructure\Logging\ActivityLogger;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Controller for synchronizing system permissions.
 */
class PermissionSystemController extends Controller
{
    use AuthorizesRequests;

    public function sync(Request $request, SyncPermissions $command): RedirectResponse
    {
        $this->authorize('system.sync-permissions');

        $request->validate([
            'confirm' => ['required', 'string'],
        ]);

        if ($request->confirm !== 'SYNC_PERMISSIONS') {
            abort(403, 'Invalid command');
        }

        $count = $command->execute();

        ActivityLogger::log([
            'action' => 'sync',
            'model_type' => 'Permission',
            'model_name' => 'System Permissions',
            'description' => "Synced {$count} permissions",
            'new_values' => ['count' => $count],
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Đã đồng bộ {$count} quyền",
        ]);
    }
}
