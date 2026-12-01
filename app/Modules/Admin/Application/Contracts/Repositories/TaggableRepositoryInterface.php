<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;

interface TaggableRepositoryInterface
{
    /** @return TaggableEntity[] */
    public function getAll(): array;

    public function create(TaggableEntity $entity): TaggableEntity;

    public function findById(int $id): TaggableEntity;

    public function update(TaggableEntity $entity): TaggableEntity;

    public function delete(int $id): bool;
}
