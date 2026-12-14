<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleAchievement;

use App\Modules\Admin\Application\Contracts\Repositories\TempleAchievementRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;

class TempleAchievementService extends BaseService
{
    public function __construct(
        protected TempleAchievementRepositoryInterface $repository
    ) {}

    /** @return array<int, TempleAchievementEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleAchievementEntity $entity): TempleAchievementEntity
    {
        return $this->transaction(fn (): TempleAchievementEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TempleAchievementEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleAchievementEntity $entity): TempleAchievementEntity
    {
        return $this->transaction(fn (): TempleAchievementEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
