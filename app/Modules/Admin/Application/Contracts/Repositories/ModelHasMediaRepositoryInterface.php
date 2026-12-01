<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;

interface ModelHasMediaRepositoryInterface
{
    /** @return ModelHasMediaEntity[] */
    public function getAll(): array;

    public function create(ModelHasMediaEntity $entity): ModelHasMediaEntity;

    public function findById(int $id): ModelHasMediaEntity;

    public function update(ModelHasMediaEntity $entity): ModelHasMediaEntity;

    public function delete(int $id): bool;
}
