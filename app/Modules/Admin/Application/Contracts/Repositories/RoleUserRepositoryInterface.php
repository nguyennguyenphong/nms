<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\RoleUser as RoleUserEntity;

/**
 * @extends BaseRepositoryInterface<RoleUserEntity>
 */
interface RoleUserRepositoryInterface extends BaseRepositoryInterface
{
    public function create(RoleUserEntity $entity): RoleUserEntity;

    public function findById(int $id): RoleUserEntity;

    public function update(RoleUserEntity $entity): RoleUserEntity;
}
