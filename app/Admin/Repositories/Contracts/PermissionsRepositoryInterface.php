<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\Permissions as PermissionsEntity;

interface PermissionsRepositoryInterface
{
    /** @return PermissionsEntity[] */
    public function getAll(): array;

    public function create(PermissionsEntity $entity): PermissionsEntity;

    public function findByCode(string $code): PermissionsEntity;

    public function update(PermissionsEntity $entity): PermissionsEntity;

    public function delete(string $code): bool;
}
