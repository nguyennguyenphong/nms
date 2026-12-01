<?php

namespace App\Modules\Admin\Application\Commands;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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
            $existing = DB::table('permissions')->pluck('name')->toArray();
            $inserted = 0;

            foreach ($this->tables as $resource => $resourceName) {
                foreach ($this->actions as $action => $actionName) {

                    $name = "{$resource}.{$action}";

                    if (in_array($name, $existing)) {
                        continue;
                    }

                    DB::table('permissions')->insert([
                        'permission_code' => Str::uuid7(),
                        'name' => $name,
                        'display_name' => "{$actionName} {$resourceName}",
                        'description' => "{$actionName} {$resourceName}",
                        'resource' => $resource,
                        'action' => $action,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $inserted++;
                }
            }

            return $inserted;
        });
    }
}
