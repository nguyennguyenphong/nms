<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

interface PermissionRoleRepositoryInterface
{
    public function deleteByRole(int $roleId): void;

    public function insertMany(int $roleId, array $permissionIds): void;
}
