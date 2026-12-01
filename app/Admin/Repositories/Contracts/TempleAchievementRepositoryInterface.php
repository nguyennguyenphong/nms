<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;

interface TempleAchievementRepositoryInterface
{
    /** @return TempleAchievementEntity[] */
    public function getAll(): array;

    public function create(TempleAchievementEntity $entity): TempleAchievementEntity;

    public function findByCode(string $code): TempleAchievementEntity;

    public function update(TempleAchievementEntity $entity): TempleAchievementEntity;

    public function delete(string $code): bool;
}
