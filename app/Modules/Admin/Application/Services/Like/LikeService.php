<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Like;

use App\Modules\Admin\Application\Contracts\Repositories\LikeRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Like as LikeEntity;

class LikeService extends BaseService
{
    public function __construct(
        protected LikeRepositoryInterface $repository,
    ) {}

    /** @return array<int, LikeEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(LikeEntity $entity): LikeEntity
    {
        return $this->transaction(fn (): LikeEntity => $this->repository->create($entity));
    }

    public function findById(int $id): LikeEntity
    {
        return $this->repository->findById($id);
    }

    public function update(LikeEntity $entity): LikeEntity
    {
        return $this->transaction(fn (): LikeEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
