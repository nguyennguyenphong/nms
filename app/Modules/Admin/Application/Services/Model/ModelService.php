<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Model;

use App\Modules\Admin\Application\Contracts\Repositories\ModelRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Model as ModelEntity;

class ModelService extends BaseService
{
    public function __construct(
        protected ModelRepositoryInterface $repository,
    ) {}

    /** @return array<int, ModelEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(ModelEntity $entity): ModelEntity
    {
        return $this->transaction(fn (): ModelEntity => $this->repository->create($entity));
    }

    public function findById(int $id): ModelEntity
    {
        return $this->repository->findById($id);
    }

    public function update(ModelEntity $entity): ModelEntity
    {
        return $this->transaction(fn (): ModelEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
