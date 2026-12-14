<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\User;

use App\Models\Role;
use App\Modules\Admin\Application\Contracts\Repositories\UserRoleRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use Illuminate\Support\Facades\DB;

class UserRoleService extends BaseService
{
    public function __construct(
        protected UserRoleRepositoryInterface $repository
    ) {}

    public function getUserRole(int $userId): ?Role
    {
        return $this->repository->getCurrentRole($userId);
    }

    public function assignRole(int $userId, int $roleId, int $actorId): void
    {
        $this->transaction(function () use ($userId, $roleId, $actorId): void {

            // Revoke old role
            DB::table('role_users')
                ->where('user_id', $userId)
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                    'revoked_by' => $actorId,
                    'updated_at' => now(),
                ]);

            // Assign new role
            DB::table('role_users')->insert([
                'user_id' => $userId,
                'role_id' => $roleId,
                'assigned_at' => now(),
                'assigned_by' => $actorId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        $currentRole = $this->getUserRole($userId);

        if ($currentRole && $currentRole->id === $roleId) {
            return;
        }

        $this->repository->assign($userId, $roleId, $actorId);
    }
}
