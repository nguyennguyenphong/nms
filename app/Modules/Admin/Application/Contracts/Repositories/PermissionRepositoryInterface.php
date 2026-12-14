<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Permission as PermissionEntity;

interface PermissionRepositoryInterface
{
    /**
     * @return array<int, PermissionEntity>
     */
    public function getAll(): array;

    public function create(PermissionEntity $entity): PermissionEntity;

    public function update(PermissionEntity $entity): PermissionEntity;

    public function paginate(int $perPage): int;

    public function findById(int $id): ?PermissionEntity;
}
