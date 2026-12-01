<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;

interface TempleAchievementRepositoryInterface
{
    /** @return TempleAchievementEntity[] */
    public function getAll(): array;

    public function create(TempleAchievementEntity $entity): TempleAchievementEntity;

    public function findById(int $id): TempleAchievementEntity;

    public function update(TempleAchievementEntity $entity): TempleAchievementEntity;

    public function delete(int $id): bool;
}
