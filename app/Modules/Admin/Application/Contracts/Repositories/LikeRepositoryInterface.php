<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Like as LikeEntity;

/**
 * @extends BaseRepositoryInterface<LikeEntity>
 */
interface LikeRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, LikeEntity>
     */
    public function getAll(): array;

    public function create(LikeEntity $entity): LikeEntity;

    public function findById(int $id): LikeEntity;

    public function update(LikeEntity $entity): LikeEntity;
}
