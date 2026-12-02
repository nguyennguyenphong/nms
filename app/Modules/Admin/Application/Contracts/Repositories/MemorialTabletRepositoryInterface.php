<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;

interface MemorialTabletRepositoryInterface
{
    /** @return MemorialTabletEntity[] */
    public function getAll(): array;

    public function getTotalMemorialTablets(): int;

    public function create(MemorialTabletEntity $entity): MemorialTabletEntity;

    public function findById(int $id): MemorialTabletEntity;

    public function update(MemorialTabletEntity $entity): MemorialTabletEntity;

    public function delete(int $id): bool;
}
