<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;

/**
 * @extends BaseRepositoryInterface<TempleHistoryTimelineEntity>
 */
interface TempleHistoryTimelineRepositoryInterface extends BaseRepositoryInterface
{
    public function create(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity;

    public function findById(int $id): TempleHistoryTimelineEntity;

    public function update(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity;
}
