<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface CharityActivityRepositoryInterface
 *
 * Contract for charity activity persistence operations.
 */
interface CharityActivityRepositoryInterface
{
    /**
     * @return CharityActivityEntity[]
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
     * Delete a charity activity record by code.
     */
    public function delete(int $id): bool;

    /**
     * Get paginated charity activities according to filters.
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    /**
     * Get total count of activities.
     */
    public function getTotalActivities(): int;

    /**
     * Get total count of soft-deleted activities.
     */
    public function getTotalDeletedData(): int;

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
