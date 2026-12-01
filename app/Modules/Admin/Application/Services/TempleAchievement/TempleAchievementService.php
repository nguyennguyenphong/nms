<?php

namespace App\Modules\Admin\Application\Services\TempleAchievement;

use App\Modules\Admin\Application\Contracts\Repositories\TempleAchievementRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;
use Illuminate\Support\Facades\DB;

class TempleAchievementService
{
    protected TempleAchievementRepositoryInterface $repository;

    public function __construct(TempleAchievementRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return TempleAchievementEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleAchievementEntity $entity): TempleAchievementEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): TempleAchievementEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleAchievementEntity $entity): TempleAchievementEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
