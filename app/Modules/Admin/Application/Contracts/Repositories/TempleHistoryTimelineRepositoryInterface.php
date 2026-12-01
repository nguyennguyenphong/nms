<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;

interface TempleHistoryTimelineRepositoryInterface
{
    /** @return TempleHistoryTimelineEntity[] */
    public function getAll(): array;

    public function create(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity;

    public function findById(int $id): TempleHistoryTimelineEntity;

    public function update(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity;

    public function delete(int $id): bool;
}
