<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\PermissionRoleRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PermissionRoleRepositoryImpl implements PermissionRoleRepositoryInterface
{
    public function deleteByRole(int $roleId): void
    {
        DB::table('permission_roles')
            ->where('role_id', $roleId)
            ->delete();
    }

    public function insertMany(int $roleId, array $permissionIds): void
    {
        $data = array_map(fn ($pid) => [
            'role_id' => $roleId,
            'permission_id' => $pid,
            'created_at' => now(),
            'updated_at' => now(),
        ], $permissionIds);

        DB::table('permission_roles')->insert($data);
    }
}
