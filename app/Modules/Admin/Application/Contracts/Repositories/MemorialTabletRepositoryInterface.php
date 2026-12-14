<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;

/**
 * @extends BaseRepositoryInterface<MemorialTabletEntity>
 */
interface MemorialTabletRepositoryInterface extends BaseRepositoryInterface
{
    public function getTotalMemorialTablets(): int;

    public function create(MemorialTabletEntity $entity): MemorialTabletEntity;

    public function findById(int $id): MemorialTabletEntity;

    public function update(MemorialTabletEntity $entity): MemorialTabletEntity;
}
