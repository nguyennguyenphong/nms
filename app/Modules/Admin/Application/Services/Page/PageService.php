<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Page;

use App\Modules\Admin\Application\Contracts\Repositories\PageRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;

class PageService extends BaseService
{
    public function __construct(
        protected PageRepositoryInterface $repository,
    ) {}

    /** @return array<int, PageEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(PageEntity $entity): PageEntity
    {
        return $this->transaction(fn (): PageEntity => $this->repository->create($entity));
    }

    public function findById(int $id): PageEntity
    {
        return $this->repository->findById($id);
    }

    public function update(PageEntity $entity): PageEntity
    {
        return $this->transaction(fn (): PageEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
