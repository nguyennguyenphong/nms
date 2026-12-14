<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleMedia;

use App\Modules\Admin\Application\Contracts\Repositories\TempleMediaRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleMediaService extends BaseService
{
    public function __construct(
        protected TempleMediaRepositoryInterface $repository
    ) {}

    /** @return array<int, TempleMediaEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleMediaEntity $entity): TempleMediaEntity
    {
        return $this->transaction(fn (): TempleMediaEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TempleMediaEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleMediaEntity $entity): TempleMediaEntity
    {
        return $this->transaction(fn (): TempleMediaEntity => $this->repository->update($entity));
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
