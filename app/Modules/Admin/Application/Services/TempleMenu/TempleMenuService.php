<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleMenu;

use App\Modules\Admin\Application\Contracts\Repositories\TempleMenuRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleMenuService extends BaseService
{
    public function __construct(
        protected TempleMenuRepositoryInterface $repository
    ) {}

    /** @return array<int, TempleMenuEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleMenuEntity $entity): TempleMenuEntity
    {
        return $this->transaction(fn (): TempleMenuEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TempleMenuEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleMenuEntity $entity): TempleMenuEntity
    {
        return $this->transaction(fn (): TempleMenuEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }
}
