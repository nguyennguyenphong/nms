<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Role;
use App\Modules\Admin\Application\Contracts\Repositories\UserRoleRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Role as RoleEntity;
use Illuminate\Support\Facades\DB;

class UserRoleRepositoryImpl extends BaseRepository implements UserRoleRepositoryInterface
{
    public function getCurrentRole(int $userId): ?RoleEntity
    {
        return Role::query()
            ->join('role_users', 'roles.id', '=', 'role_users.role_id')
            ->where('role_users.user_id', $userId)
            ->whereNull('role_users.revoked_at')
            ->select('roles.*')
            ->first();
    }

    public function assign(int $userId, int $roleId, int $adminId): void
    {
        DB::transaction(function () use ($userId, $roleId, $adminId) {

            // 1. Revoke old roles
            DB::table('role_users')
                ->where('user_id', $userId)
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                    'revoked_by' => $adminId,
                ]);

            // 2. Assign new role
            DB::table('role_users')->insert([
                'user_id' => $userId,
                'role_id' => $roleId,
                'assigned_at' => now(),
                'assigned_by' => $adminId,
            ]);
        });
    }
}
