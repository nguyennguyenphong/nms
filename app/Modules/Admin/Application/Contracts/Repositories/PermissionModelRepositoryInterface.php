<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;

interface PermissionModelRepositoryInterface
{
    /** @return PermissionModelEntity[] */
    public function getAll(): array;

    public function create(PermissionModelEntity $entity): PermissionModelEntity;

    public function findById(int $id): PermissionModelEntity;

    public function update(PermissionModelEntity $entity): PermissionModelEntity;

    public function delete(int $id): bool;
}
