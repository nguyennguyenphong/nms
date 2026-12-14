<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleTag;

use App\Modules\Admin\Application\Contracts\Repositories\TempleTagRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;

class TempleTagService extends BaseService
{
    public function __construct(
        protected TempleTagRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, TempleTagEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleTagEntity $entity): TempleTagEntity
    {
        return $this->transaction(fn (): TempleTagEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TempleTagEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleTagEntity $entity): TempleTagEntity
    {
        return $this->transaction(fn (): TempleTagEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
