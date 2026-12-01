<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\Permission as PermissionEntity;

interface PermissionRepositoryInterface
{
    /** @return PermissionEntity[] */
    public function getAll(): array;

    public function create(PermissionEntity $entity): PermissionEntity;

    public function update(PermissionEntity $entity): PermissionEntity;

    public function paginate(int $perPage): int;

    public function findById(int $id): ?PermissionEntity;
}
