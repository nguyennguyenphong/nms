<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;

interface ContentRevisionRepositoryInterface
{
    /** @return ContentRevisionEntity[] */
    public function getAll(): array;

    public function create(ContentRevisionEntity $entity): ContentRevisionEntity;

    public function findById(int $id): ContentRevisionEntity;

    public function update(ContentRevisionEntity $entity): ContentRevisionEntity;

    public function delete(int $id): bool;
}
