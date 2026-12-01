<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\RoleUser as RoleUserEntity;

interface RoleUserRepositoryInterface
{
    /** @return RoleUserEntity[] */
    public function getAll(): array;

    public function create(RoleUserEntity $entity): RoleUserEntity;

    public function findById(int $id): RoleUserEntity;

    public function update(RoleUserEntity $entity): RoleUserEntity;

    public function delete(int $id): bool;
}
