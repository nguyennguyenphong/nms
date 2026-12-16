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
            ->join('role_user', 'role.id', '=', 'role_user.role_id')
            ->where('role_user.user_id', $userId)
            ->where('role_user.is_active', true)
            ->whereNull('role_user.revoked_at')
            ->whereNull('role_user.deleted_at')
            ->select('role.*')
            ->first();
    }

    public function assign(int $userId, int $roleId, int $adminId): void
    {
        DB::transaction(function () use ($userId, $roleId, $adminId) {
            DB::table('role_user')
                ->where('user_id', $userId)
                ->whereNull('revoked_at')
                ->whereNull('deleted_at')
                ->update([
                    'is_active' => false,
                    'revoked_at' => now(),
                    'revoked_by' => $adminId,
                    'updated_at' => now(),
                ]);

            DB::table('role_user')->insert([
                'user_id' => $userId,
                'role_id' => $roleId,
                'is_active' => true,
                'assigned_at' => now(),
                'assigned_by' => $adminId,
                'created_by' => $actorId = $adminId,
                'updated_by' => $actorId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }
}
