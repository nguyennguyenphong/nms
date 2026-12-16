<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\RoleUser;

use App\Models\Role;
use App\Modules\Admin\Application\Contracts\Repositories\UserRoleRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use Illuminate\Support\Facades\DB;

class RoleUserAssignmentService extends BaseService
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
            DB::table('role_user')
                ->where('user_id', $userId)
                ->whereNull('revoked_at')
                ->whereNull('deleted_at')
                ->update([
                    'is_active' => false,
                    'revoked_at' => now(),
                    'revoked_by' => $actorId,
                    'updated_at' => now(),
                ]);

            DB::table('role_user')->insert([
                'user_id' => $userId,
                'role_id' => $roleId,
                'is_active' => true,
                'assigned_at' => now(),
                'assigned_by' => $actorId,
                'created_by' => $actorId,
                'updated_by' => $actorId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }
}
