<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\ContentRevision;

use App\Modules\Admin\Application\Contracts\Repositories\ContentRevisionRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;

class ContentRevisionService extends BaseService
{
    public function __construct(
        protected ContentRevisionRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, ContentRevisionEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(ContentRevisionEntity $entity): ContentRevisionEntity
    {
        return $this->transaction(fn (): ContentRevisionEntity => $this->repository->create($entity));
    }

    public function findById(int $id): ContentRevisionEntity
    {
        return $this->repository->findById($id);
    }

    public function update(ContentRevisionEntity $entity): ContentRevisionEntity
    {
        return $this->transaction(fn (): ContentRevisionEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
