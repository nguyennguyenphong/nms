<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Permissions as PermissionsEntity;

interface PermissionsRepositoryInterface
{
    /** @return PermissionsEntity[] */
    public function getAll(): array;

    public function create(PermissionsEntity $entity): PermissionsEntity;

    public function findByCode(string $code): PermissionsEntity;

    public function update(PermissionsEntity $entity): PermissionsEntity;

    public function delete(string $code): bool;
}
