<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\ModelHasMedia;

use App\Modules\Admin\Application\Contracts\Repositories\ModelHasMediaRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\ModelHasMedia as ModelHasMediaEntity;

class ModelHasMediaService extends BaseService
{
    public function __construct(
        protected ModelHasMediaRepositoryInterface $repository,
    ) {}

    /** @return array<int, ModelHasMediaEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(ModelHasMediaEntity $entity): ModelHasMediaEntity
    {
        return $this->transaction(fn (): ModelHasMediaEntity => $this->repository->create($entity));
    }

    public function findById(int $id): ModelHasMediaEntity
    {
        return $this->repository->findById($id);
    }

    public function update(ModelHasMediaEntity $entity): ModelHasMediaEntity
    {
        return $this->transaction(fn (): ModelHasMediaEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
