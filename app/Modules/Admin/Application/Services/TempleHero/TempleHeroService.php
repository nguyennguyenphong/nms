<?php

namespace App\Modules\Admin\Application\Services\TempleHero;

use App\Modules\Admin\Domain\Entities\TempleHero as TempleHeroEntity;
use App\Modules\Admin\Application\Contracts\Repositories\TempleHeroRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TempleHeroService
{
    protected TempleHeroRepositoryInterface $repository;

    public function __construct(TempleHeroRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return TempleHeroEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleHeroEntity $entity): TempleHeroEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): TempleHeroEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleHeroEntity $entity): TempleHeroEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
