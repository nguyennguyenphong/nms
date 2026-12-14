<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;

/**
 * @extends BaseRepositoryInterface<TempleTagEntity>
 */
interface TempleTagRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, TempleTagEntity>
     */
    public function getAll(): array;

    public function create(TempleTagEntity $entity): TempleTagEntity;

    public function findById(int $id): TempleTagEntity;

    public function update(TempleTagEntity $entity): TempleTagEntity;
}
