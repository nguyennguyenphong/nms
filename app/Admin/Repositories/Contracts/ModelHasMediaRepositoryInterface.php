<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;

interface ModelHasMediaRepositoryInterface
{
    /** @return ModelHasMediaEntity[] */
    public function getAll(): array;

    public function create(ModelHasMediaEntity $entity): ModelHasMediaEntity;

    public function findById(int $id): ModelHasMediaEntity;

    public function update(ModelHasMediaEntity $entity): ModelHasMediaEntity;

    public function delete(int $id): bool;
}
