<?php

namespace App\Modules\Admin\Application\Services\Permission;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PermissionGenerator
{
    private array $tables = [
        'news' => 'Tin tức',
        'events' => 'Sự kiện',
        'users' => 'Người dùng',
        'settings' => 'Cài đặt',
    ];

    private array $actions = [
        'create' => 'Thêm',
        'read' => 'Xem',
        'update' => 'Sửa',
        'delete' => 'Xóa',
    ];

    public function generate(): int
    {
        $permissions = [];

        foreach ($this->tables as $resource => $displayName) {
            foreach ($this->actions as $action => $actionName) {
                $permissions[] = [
                    'permission_code' => (string) Str::uuid7(),
                    'name' => "{$resource}.{$action}",
                    'display_name' => "{$actionName} {$displayName}",
                    'description' => "{$actionName} {$displayName}",
                    'resource' => $resource,
                    'action' => $action,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('permissions')->upsert(
            $permissions,
            ['resource', 'action'],
            ['display_name', 'description', 'updated_at']
        );

        return count($permissions);
    }
}
