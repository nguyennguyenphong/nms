<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Repository interface defining persistence contracts for Donation entities.
 */
interface DonationRepositoryInterface
{
    /**
     * Retrieve all donation records.
     *
     * @return DonationEntity[]
     */
    public function getAll(): array;

    /**
     * Persist a newly created Donation entity.
     */
    public function create(DonationEntity $entity): DonationEntity;

    /**
     * Find a single Donation entity by ID.
     */
    public function findById(int $id): DonationEntity;

    /**
     * Update an existing Donation entity with optimistic concurrency checking.
     */
    public function update(DonationEntity $entity): DonationEntity;

    /**
     * Soft-delete a donation record by ID.
     */
    public function delete(int $id): bool;

    /**
     * Retrieve paginated donation records based on filter criteria.
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    /**
     * Get total count of active donation records.
     */
    public function getTotalDonations(): int;

    /**
     * Get aggregated donation statistics in a single query.
     *
     * @return array{total: int, confirmed: int, pending: int, deleted: int, totalConfirmedAmount: float}
     */
    public function getStats(): array;

    /**
     * Get total count of soft-deleted donation records.
     */
    public function getTotalDeletedDonations(): int;

    /**
     * Get total count of pending donations awaiting reconciliation.
     */
    public function getTotalPendingDonations(): int;

    /**
     * Get total count of confirmed donations.
     */
    public function getTotalConfirmedDonations(): int;

    /**
     * Calculate aggregate sum of confirmed donations (in VND).
     */
    public function getTotalAmountConfirmed(): float;

    /**
     * Perform an immediate status transition (e.g., quick confirmation).
     */
    public function quickStatusUpdate(int $id, string $status, ?int $userId, ?int $expectedVersion = null): DonationEntity;
}
