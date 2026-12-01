<?php

namespace App\Admin\Repositories\Contracts;

use App\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;

interface TempleHistoryTimelineRepositoryInterface
{
    /** @return TempleHistoryTimelineEntity[] */
    public function getAll(): array;

    public function create(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity;

    public function findByCode(string $code): TempleHistoryTimelineEntity;

    public function update(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity;

    public function delete(string $code): bool;
}
