<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;

/**
 * @extends BaseRepositoryInterface<BookmarkEntity>
 */
interface BookmarkRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, BookmarkEntity>
     */
    public function getAll(): array;

    public function create(BookmarkEntity $entity): BookmarkEntity;

    public function findById(int $id): BookmarkEntity;

    public function update(BookmarkEntity $entity): BookmarkEntity;
}
