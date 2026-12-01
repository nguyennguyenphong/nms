<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Role as RoleEntity;

interface RoleRepositoryInterface
{
    /** @return RoleEntity[] */
    public function getAll(): array;

    public function create(RoleEntity $entity): RoleEntity;

    public function findById(int $id): ?RoleEntity;

    public function update(RoleEntity $entity): RoleEntity;

    public function delete(string $code): bool;

    public function paginate(): int;

    public function syncPermissions(int $roleId, array $permissionIds): void;
}
