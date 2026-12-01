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

    public function findById(int $id): TempleAchievementEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleAchievementEntity $entity): TempleAchievementEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn () => $this->repository->delete($id));
    }
}
