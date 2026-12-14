<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\StatsRepositoryInterface;
use App\Modules\Admin\Application\Contracts\Repositories\Concerns\TrashCountRepositoryInterface;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;

/**
 * Contract for charity activity persistence operations.
 *
 * @extends BaseRepositoryInterface<CharityActivityEntity>
 */
interface CharityActivityRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface, StatsRepositoryInterface, TrashCountRepositoryInterface
{
    /**
     * @return array<int, CharityActivityEntity>
     */
    public function getAll(): array;

    /**
     * Create a new charity activity record.
     */
    public function create(CharityActivityEntity $entity): CharityActivityEntity;

    /**
     * Find a charity activity by ID.
     */
    public function findById(int $id): CharityActivityEntity;

    /**
     * Update an existing charity activity with optimistic locking.
     */
    public function update(CharityActivityEntity $entity): CharityActivityEntity;

    /**
     * Get total count of activities.
     */
    public function getTotalActivities(): int;

    /**
     * Get total count of cancelled activities.
     */
    public function getTotalHiddenData(): int;

    /**
     * Get aggregated statistics for charity activities.
     *
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;

    /**
     * Update the charity activity status with optimistic concurrency control.
     */
    public function quickStatusUpdate(int $id, string $status, ?int $userId, ?int $expectedVersion = null): CharityActivityEntity;
}
