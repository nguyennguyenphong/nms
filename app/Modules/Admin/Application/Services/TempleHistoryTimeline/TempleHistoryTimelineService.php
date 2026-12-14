<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleHistoryTimeline;

use App\Modules\Admin\Application\Contracts\Repositories\TempleHistoryTimelineRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;

class TempleHistoryTimelineService extends BaseService
{
    public function __construct(
        protected TempleHistoryTimelineRepositoryInterface $repository
    ) {}

    /** @return array<int, TempleHistoryTimelineEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity
    {
        return $this->transaction(fn (): TempleHistoryTimelineEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TempleHistoryTimelineEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity
    {
        return $this->transaction(fn (): TempleHistoryTimelineEntity => $this->repository->update($entity));
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }
}
