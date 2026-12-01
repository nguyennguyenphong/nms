<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\Role as RoleEntity;

interface UserRoleRepositoryInterface
{
    public function getCurrentRole(int $userId): ?RoleEntity;

    public function assign(int $userId, int $roleId, int $adminId): void;
}
