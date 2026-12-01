<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\Model as ModelEntity;

interface ModelRepositoryInterface
{
    /** @return ModelEntity[] */
    public function getAll(): array;

    public function create(ModelEntity $entity): ModelEntity;

    public function findByCode(string $code): ModelEntity;

    public function update(ModelEntity $entity): ModelEntity;

    public function delete(string $code): bool;
}
