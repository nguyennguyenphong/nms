<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\Like as LikeEntity;

interface LikeRepositoryInterface
{
    /** @return LikeEntity[] */
    public function getAll(): array;

    public function create(LikeEntity $entity): LikeEntity;

    public function findById(int $id): LikeEntity;

    public function update(LikeEntity $entity): LikeEntity;

    public function delete(int $id): bool;
}
