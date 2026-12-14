<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Role as RoleEntity;

/**
 * @extends BaseRepositoryInterface<RoleEntity>
 */
interface RoleRepositoryInterface extends BaseRepositoryInterface
{
    public function create(RoleEntity $entity): RoleEntity;

    public function findById(int $id): ?RoleEntity;

    public function update(RoleEntity $entity): RoleEntity;

    public function paginate(): int;

    /**
     * @param  array<int, int>  $permissionIds
     */
    public function syncPermissions(int $roleId, array $permissionIds): void;
}
