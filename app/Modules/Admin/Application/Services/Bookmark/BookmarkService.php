<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Bookmark;

use App\Modules\Admin\Application\Contracts\Repositories\BookmarkRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;

class BookmarkService extends BaseService
{
    public function __construct(
        protected BookmarkRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, BookmarkEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(BookmarkEntity $entity): BookmarkEntity
    {
        return $this->transaction(fn (): BookmarkEntity => $this->repository->create($entity));
    }

    public function findById(int $id): BookmarkEntity
    {
        return $this->repository->findById($id);
    }

    public function update(BookmarkEntity $entity): BookmarkEntity
    {
        return $this->transaction(fn (): BookmarkEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
