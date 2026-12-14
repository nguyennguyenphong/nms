<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

interface PermissionRoleRepositoryInterface
{
    public function deleteByRole(int $roleId): void;

    /**
     * @param  array<int, int>  $permissionIds
     */
    public function insertMany(int $roleId, array $permissionIds): void;
}
