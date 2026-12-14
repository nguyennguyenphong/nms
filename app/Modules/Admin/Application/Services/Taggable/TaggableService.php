<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Taggable;

use App\Modules\Admin\Application\Contracts\Repositories\TaggableRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Taggable as TaggableEntity;

class TaggableService extends BaseService
{
    public function __construct(
        protected TaggableRepositoryInterface $repository
    ) {}

    /** @return array<int, TaggableEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TaggableEntity $entity): TaggableEntity
    {
        return $this->transaction(fn (): TaggableEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TaggableEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TaggableEntity $entity): TaggableEntity
    {
        return $this->transaction(fn (): TaggableEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
