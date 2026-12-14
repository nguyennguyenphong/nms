<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Donation;

use App\Models\CharityActivity;
use App\Models\Donation as DonationModel;
use App\Models\DonationFund;
use App\Modules\Admin\Application\Contracts\Repositories\DonationRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Donation\DonationDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Core business service for managing donations and maintaining financial integrity.
 */
class DonationService extends BaseService
{
    public const STATS_CACHE_KEY = 'donation_stats';

    public function __construct(
        protected DonationRepositoryInterface $repository,
        protected DonationChangeDetector $changeDetector,
    ) {}

    /**
     * Retrieve all donations.
     *
     * @return array<int, DonationEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * Retrieve paginated donations matching filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Retrieve aggregated donation statistics.
     *
     * @return array{total: int, confirmed: int, pending: int, deleted: int, totalConfirmedAmount: float}
     */
    public function getStats(): array
    {
        /** @var array{total: int, confirmed: int, pending: int, deleted: int, totalConfirmedAmount: float} */
        return $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );
    }

    /**
     * Create a new donation record and adjust running fund totals if confirmed.
     */
    public function create(DonationDTO $dto): DonationEntity
    {
        return $this->transaction(function () use ($dto): DonationEntity {
            $id = ! empty($dto->id) ? $dto->id : '';

            $confirmedAt = $dto->confirmedAt;
            $confirmedBy = $dto->confirmedBy;

            // Auto-timestamp and stamp approver when recorded directly as confirmed
            if ($dto->status === DonationStatus::CONFIRMED->value) {
                $confirmedAt = $confirmedAt ?? now();
                $confirmedBy = $confirmedBy ?? $dto->createdBy;
            }

            $entity = DonationEntity::create(
                fundId: $dto->fundId,
                buddhistId: $dto->buddhistId,
                donorName: $dto->donorName,
                donorPhone: $dto->donorPhone,
                donorEmail: $dto->donorEmail,
                isAnonymous: $dto->isAnonymous,
                amount: $dto->amount,
                currency: $dto->currency,
                paymentMethod: $dto->paymentMethod,
                paymentReference: $dto->paymentReference,
                dedicationNote: $dto->dedicationNote,
                relatedEventId: $dto->relatedEventId,
                status: $dto->status,
                confirmedAt: $confirmedAt,
                confirmedBy: $confirmedBy,
                receiptIssued: $dto->receiptIssued,
                receiptUrl: $dto->receiptUrl,
                createdBy: $dto->createdBy,
                updatedBy: $dto->updatedBy,
                charityActivityId: $dto->charityActivityId
            );

            $created = $this->repository->create($entity);

            // Sync fund & activity balance if confirmed
            if ($created->getStatus() === DonationStatus::CONFIRMED->value) {
                $this->syncFundAndActivityBalance($created->getFundId(), $created->getCharityActivityId());
            }

            return $this->repository->findById($created->getId());
        });
    }

    /**
     * Find a donation by ID.
     */
    public function findById(int $id): DonationEntity
    {
        return $this->repository->findById($id);
    }

    /**
     * Update an existing donation and synchronize running balances accordingly.
     */
    public function update(DonationDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById($dto->id);

            if (! $existing) {
                throw new NotFoundException('Not found donation by code: '.$dto->id);
            }

            if ($existing->getVersion() !== $dto->version) {
                throw new ConcurrencyException(
                    'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
                );
            }

            if (! $this->changeDetector->hasChanges($existing, $dto)) {
                return new UpdateResult($existing, false);
            }

            $confirmedAt = $dto->confirmedAt;
            $confirmedBy = $dto->confirmedBy;

            // If transitioning to confirmed, set confirmation metadata
            if ($dto->status === DonationStatus::CONFIRMED->value && $existing->getStatus() !== DonationStatus::CONFIRMED->value) {
                $confirmedAt = $confirmedAt ?? now();
                $confirmedBy = $confirmedBy ?? $dto->updatedBy;
            } elseif ($dto->status !== DonationStatus::CONFIRMED->value) {
                // If moving away from confirmed, clear confirmation timestamps
                $confirmedAt = null;
                $confirmedBy = null;
            }

            $entity = DonationEntity::update(
                id: $existing->getId(),
                fundId: $dto->fundId,
                buddhistId: $dto->buddhistId,
                donorName: $dto->donorName,
                donorPhone: $dto->donorPhone,
                donorEmail: $dto->donorEmail,
                isAnonymous: $dto->isAnonymous,
                amount: $dto->amount,
                currency: $dto->currency,
                paymentMethod: $dto->paymentMethod,
                paymentReference: $dto->paymentReference,
                dedicationNote: $dto->dedicationNote,
                relatedEventId: $dto->relatedEventId,
                status: $dto->status,
                confirmedAt: $confirmedAt,
                confirmedBy: $confirmedBy,
                receiptIssued: $dto->receiptIssued,
                receiptUrl: $dto->receiptUrl,
                version: $dto->version,
                updatedBy: $dto->updatedBy,
                charityActivityId: $dto->charityActivityId
            );

            $updated = $this->repository->update($entity);

            // Rebalance funds if status or amounts changed
            $this->syncFundAndActivityBalance($existing->getFundId(), $existing->getCharityActivityId());
            if ($existing->getFundId() !== $updated->getFundId() || $existing->getCharityActivityId() !== $updated->getCharityActivityId()) {
                $this->syncFundAndActivityBalance($updated->getFundId(), $updated->getCharityActivityId());
            }

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete a donation by its code and recalculate balances.
     */
    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $existing = $this->repository->findById($id);
            $deleted = $this->repository->delete($id);

            if ($deleted && $existing->getStatus() === DonationStatus::CONFIRMED->value) {
                $this->syncFundAndActivityBalance($existing->getFundId(), $existing->getCharityActivityId());
            }

            return $deleted;
        });
    }

    /**
     * Quick confirm a pending donation.
     */
    public function confirmDonation(int $id, int $userId): DonationEntity
    {
        return $this->transaction(function () use ($id, $userId): DonationEntity {
            $updated = $this->repository->quickStatusUpdate($id, DonationStatus::CONFIRMED->value, $userId);
            $this->syncFundAndActivityBalance($updated->getFundId(), $updated->getCharityActivityId());

            return $updated;
        });
    }

    /**
     * Update donation status and recalculate running balances.
     */
    public function updateStatus(int $id, string $status, int $userId, ?int $version = null): DonationEntity
    {
        return $this->transaction(function () use ($id, $status, $userId, $version): DonationEntity {
            $updated = $this->repository->quickStatusUpdate($id, $status, $userId, $version);
            $this->syncFundAndActivityBalance($updated->getFundId(), $updated->getCharityActivityId());

            return $updated;
        });
    }

    public function getTotalDonations(): int
    {
        return $this->repository->getTotalDonations();
    }

    public function getTotalDeletedDonations(): int
    {
        return $this->repository->getTotalDeletedDonations();
    }

    public function getTotalPendingDonations(): int
    {
        return $this->repository->getTotalPendingDonations();
    }

    public function getTotalConfirmedDonations(): int
    {
        return $this->repository->getTotalConfirmedDonations();
    }

    public function getTotalAmountConfirmed(): float
    {
        return $this->repository->getTotalAmountConfirmed();
    }

    /**
     * Keep the denormalized `raised_amount` running total in sync for the fund and charity activity.
     */
    protected function syncFundAndActivityBalance(int $fundId, ?int $charityActivityId): void
    {
        // Recalculate fund raised amount
        $fundTotal = DonationModel::query()
            ->where('fund_id', $fundId)
            ->where('status', DonationStatus::CONFIRMED->value)
            ->whereNull('deleted_at')
            ->sum('amount');

        DonationFund::query()
            ->where('id', $fundId)
            ->update(['raised_amount' => (float) $fundTotal]);

        // Recalculate charity activity raised amount if linked
        if ($charityActivityId) {
            $activityTotal = DonationModel::query()
                ->where('charity_activity_id', $charityActivityId)
                ->where('status', DonationStatus::CONFIRMED->value)
                ->whereNull('deleted_at')
                ->sum('amount');

            CharityActivity::query()
                ->where('id', $charityActivityId)
                ->update(['raised_amount' => (float) $activityTotal]);
        }
    }
}
