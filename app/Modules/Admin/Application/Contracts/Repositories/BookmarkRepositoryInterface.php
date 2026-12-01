<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;

interface BookmarkRepositoryInterface
{
    /** @return BookmarkEntity[] */
    public function getAll(): array;

    public function create(BookmarkEntity $entity): BookmarkEntity;

    public function findById(int $id): BookmarkEntity;

    public function update(BookmarkEntity $entity): BookmarkEntity;

    public function delete(int $id): bool;
}
