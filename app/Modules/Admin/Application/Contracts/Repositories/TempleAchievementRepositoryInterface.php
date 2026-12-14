<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleAchievement as TempleAchievementEntity;

/**
 * @extends BaseRepositoryInterface<TempleAchievementEntity>
 */
interface TempleAchievementRepositoryInterface extends BaseRepositoryInterface
{
    public function create(TempleAchievementEntity $entity): TempleAchievementEntity;

    public function findById(int $id): TempleAchievementEntity;

    public function update(TempleAchievementEntity $entity): TempleAchievementEntity;
}
