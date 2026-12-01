<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;

interface PermissionModelRepositoryInterface
{
    /** @return PermissionModelEntity[] */
    public function getAll(): array;

    public function create(PermissionModelEntity $entity): PermissionModelEntity;

    public function findByCode(string $code): PermissionModelEntity;

    public function update(PermissionModelEntity $entity): PermissionModelEntity;

    public function delete(string $code): bool;
}
