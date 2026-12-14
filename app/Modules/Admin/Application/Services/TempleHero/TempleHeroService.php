<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleHero;

use App\Modules\Admin\Application\Contracts\Repositories\TempleHeroRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;

class TempleHeroService extends BaseService
{
    public function __construct(
        protected TempleHeroRepositoryInterface $repository
    ) {}

    /** @return array<int, TempleHeroEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleHeroEntity $entity): TempleHeroEntity
    {
        return $this->transaction(fn (): TempleHeroEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TempleHeroEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleHeroEntity $entity): TempleHeroEntity
    {
        return $this->transaction(fn (): TempleHeroEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
