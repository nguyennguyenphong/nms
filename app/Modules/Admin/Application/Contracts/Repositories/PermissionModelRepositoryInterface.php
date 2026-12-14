<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\PermissionModel as PermissionModelEntity;

/**
 * @extends BaseRepositoryInterface<PermissionModelEntity>
 */
interface PermissionModelRepositoryInterface extends BaseRepositoryInterface
{
    public function create(PermissionModelEntity $entity): PermissionModelEntity;

    public function findById(int $id): PermissionModelEntity;

    public function update(PermissionModelEntity $entity): PermissionModelEntity;
}
