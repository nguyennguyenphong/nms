<?php

namespace App\Admin\Repositories\Contracts;

interface PermissionRoleRepositoryInterface
{
    public function deleteByRole(int $roleId): void;

    public function insertMany(int $roleId, array $permissionIds): void;
}
