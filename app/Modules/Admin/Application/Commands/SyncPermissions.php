<?php

namespace App\Modules\Admin\Application\Commands;

use Illuminate\Support\Facades\DB;

class SyncPermissions
{
    private array $tables = [
        'news' => 'Tin tức',
        'events' => 'Sự kiện',
        'users' => 'Người dùng',
    ];

    private array $actions = [
        'create' => 'Thêm',
        'read' => 'Xem',
        'update' => 'Sửa',
        'delete' => 'Xóa',
    ];

    public function execute(): int
    {
        return DB::transaction(function () {
            $inserted = 0;

            foreach ($this->tables as $resource => $resourceName) {
                foreach ($this->actions as $action => $actionName) {

                    $exists = DB::table('permissions')
                        ->where('resource', $resource)
                        ->where('action', $action)
                        ->exists();

                    DB::table('permissions')->updateOrInsert([
                        'resource' => $resource,
                        'action' => $action,
                    ], [
                        'permission_name' => "{$resource}.{$action}",
                        'description' => "{$actionName} {$resourceName}",
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    if (! $exists) {
                        $inserted++;
                    }
                }
            }

            return $inserted;
        });
    }
}
