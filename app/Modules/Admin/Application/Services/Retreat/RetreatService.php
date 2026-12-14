<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Retreat;

use App\Modules\Admin\Application\Contracts\Repositories\RetreatRepositoryInterface;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class RetreatService extends BaseService
{
    public const STATS_CACHE_KEY = 'retreat_stats';

    public function __construct(
        protected RetreatRepositoryInterface $repository,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int, ongoing: int}
     */
    public function getStats(): array
    {
        /** @var array{total: int, active: int, hidden: int, deleted: int, ongoing: int} $stats */
        $stats = $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );

        return $stats;
    }

    /** @return array<int, RetreatEntity> */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(RetreatEntity $entity): RetreatEntity
    {
        return $this->transaction(function () use ($entity): RetreatEntity {
            $created = $this->repository->create($entity);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $created;
        });
    }

    public function findById(int $id): RetreatEntity
    {
        return $this->repository->findById($id);
    }

    public function update(RetreatEntity $entity): RetreatEntity
    {
        return $this->transaction(function () use ($entity): RetreatEntity {
            $updated = $this->repository->update($entity);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $updated;
        });
    }

    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $deleted = $this->repository->delete($id);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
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
