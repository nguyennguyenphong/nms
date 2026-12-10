<?php

namespace App\Modules\Admin\Application\Services\Retreat;

use App\Modules\Admin\Application\Contracts\Repositories\RetreatRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RetreatService
{
    public const STATS_CACHE_KEY = 'retreat_stats';

    protected RetreatRepositoryInterface $repository;

    public function __construct(RetreatRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, ongoing: int}
     */
    public function getStats(): array
    {
        return Cache::remember(
            self::STATS_CACHE_KEY,
            now()->addMinutes(10),
            fn (): array => $this->repository->getStats()
        );
    }

    /** @return RetreatEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(RetreatEntity $entity): RetreatEntity
    {
        return DB::transaction(function () use ($entity): RetreatEntity {
            $created = $this->repository->create($entity);
            Cache::forget(self::STATS_CACHE_KEY);

            return $created;
        });
    }

    public function findById(int $id): RetreatEntity
    {
        return $this->repository->findById($id);
    }

    public function update(RetreatEntity $entity): RetreatEntity
    {
        return DB::transaction(function () use ($entity): RetreatEntity {
            $updated = $this->repository->update($entity);
            Cache::forget(self::STATS_CACHE_KEY);

            return $updated;
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id): bool {
            $deleted = $this->repository->delete($id);
            Cache::forget(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function getTotalRetreats(): int
    {
        return $this->repository->getTotalRetreats();
    }

    public function getTotalDeletedRetreats(): int
    {
        return $this->repository->getTotalDeletedRetreats();
    }

    public function getTotalHiddenRetreats(): int
    {
        return $this->repository->getTotalHiddenRetreats();
    }

    public function getTotalOngoingRetreats(): int
    {
        return $this->repository->getTotalOngoingRetreats();
    }
}
