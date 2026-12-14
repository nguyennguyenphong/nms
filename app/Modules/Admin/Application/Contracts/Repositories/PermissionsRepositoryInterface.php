<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Permissions as PermissionsEntity;

/**
 * @extends BaseRepositoryInterface<PermissionsEntity>
 */
interface PermissionsRepositoryInterface extends BaseRepositoryInterface
{
    public function create(PermissionsEntity $entity): PermissionsEntity;

    public function findById(int $id): PermissionsEntity;

    public function update(PermissionsEntity $entity): PermissionsEntity;
}
