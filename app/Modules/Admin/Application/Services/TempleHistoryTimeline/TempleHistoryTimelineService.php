<?php

namespace App\Modules\Admin\Application\Services\TempleHistoryTimeline;

use App\Modules\Admin\Application\Contracts\Repositories\TempleHistoryTimelineRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleHistoryTimeline as TempleHistoryTimelineEntity;
use Illuminate\Support\Facades\DB;

class TempleHistoryTimelineService
{
    protected TempleHistoryTimelineRepositoryInterface $repository;

    public function __construct(TempleHistoryTimelineRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return TempleHistoryTimelineEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): TempleHistoryTimelineEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleHistoryTimelineEntity $entity): TempleHistoryTimelineEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
