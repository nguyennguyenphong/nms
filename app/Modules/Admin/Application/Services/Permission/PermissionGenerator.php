<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Permission;

use Illuminate\Support\Facades\DB;

class PermissionGenerator
{
    /** @var array<string, string> */
    private array $tables = [
        'news' => 'Tin tức',
        'events' => 'Sự kiện',
        'users' => 'Người dùng',
        'settings' => 'Cài đặt',
    ];

    /** @var array<string, string> */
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
                    'permission_name' => "{$resource}.{$action}",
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
            ['permission_name', 'description', 'updated_at']
        );

        return count($permissions);
    }
}
