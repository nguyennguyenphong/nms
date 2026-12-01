<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Commands\SyncPermissions;
use App\Modules\Admin\Infrastructure\Logging\ActivityLogger;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class PermissionSystemController extends Controller
{
    use AuthorizesRequests;

    public function sync(Request $request, SyncPermissions $command)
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
