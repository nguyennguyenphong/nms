<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Faq;

use App\Modules\Admin\Application\Contracts\Repositories\FaqRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;

class FaqService extends BaseService
{
    public function __construct(
        protected FaqRepositoryInterface $repository,
    ) {}

    /** @return array<int, FaqEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(FaqEntity $entity): FaqEntity
    {
        return $this->transaction(fn (): FaqEntity => $this->repository->create($entity));
    }

    public function findById(int $id): FaqEntity
    {
        return $this->repository->findById($id);
    }

    public function update(FaqEntity $entity): FaqEntity
    {
        return $this->transaction(fn (): FaqEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
