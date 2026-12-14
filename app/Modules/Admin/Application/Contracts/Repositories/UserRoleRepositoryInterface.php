<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Role as RoleEntity;

interface UserRoleRepositoryInterface
{
    public function getCurrentRole(int $userId): ?RoleEntity;

    public function assign(int $userId, int $roleId, int $adminId): void;
}
