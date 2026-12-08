<?php

namespace App\Modules\Admin\Application\Services\Donation;

use App\Models\CharityActivity;
use App\Models\Donation as DonationModel;
use App\Models\DonationFund;
use App\Modules\Admin\Application\Contracts\Repositories\DonationRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Donation\DonationDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Core business service for managing donations and maintaining financial integrity.
 */
class DonationService
{
    public function __construct(
        protected DonationRepositoryInterface $repository
    ) {}

    /**
     * Retrieve all donations.
     *
     * @return DonationEntity[]
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * Retrieve paginated donations matching filters.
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
        return $this->repository->getStats();
    }

    /**
     * Create a new donation record and adjust running fund totals if confirmed.
     */
    public function create(DonationDTO $dto): DonationEntity
    {
        return DB::transaction(function () use ($dto) {
            $id = ! empty($dto->id) ? $dto->id : '';

            $confirmedAt = $dto->confirmed_at;
            $confirmedBy = $dto->confirmed_by;

            // Auto-timestamp and stamp approver when recorded directly as confirmed
            if ($dto->status === DonationStatus::CONFIRMED->value) {
                $confirmedAt = $confirmedAt ?? now();
                $confirmedBy = $confirmedBy ?? $dto->created_by;
            }

            $entity = DonationEntity::create(
                fund_id: $dto->fund_id,
                buddhist_id: $dto->buddhist_id,
                donor_name: $dto->donor_name,
                donor_phone: $dto->donor_phone,
                donor_email: $dto->donor_email,
                is_anonymous: $dto->is_anonymous,
                amount: $dto->amount,
                currency: $dto->currency,
                payment_method: $dto->payment_method,
                payment_reference: $dto->payment_reference,
                dedication_note: $dto->dedication_note,
                related_event_id: $dto->related_event_id,
                status: $dto->status,
                confirmed_at: $confirmedAt,
                confirmed_by: $confirmedBy,
                receipt_issued: $dto->receipt_issued,
                receipt_url: $dto->receipt_url,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by,
                charity_activity_id: $dto->charity_activity_id
            );

            $created = $this->repository->create($entity);

            // Sync fund & activity balance if confirmed
            if ($created->getStatus() === DonationStatus::CONFIRMED->value) {
                $this->syncFundAndActivityBalance($created->getFundId(), $created->getCharityActivityId());
            }

            return $created;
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
        return DB::transaction(function () use ($dto) {
            $existing = $this->repository->findById($dto->id);

            if (! $existing) {
                throw new NotFoundException('Not found donation by code: '.$dto->id);
            }

            if (! $this->hasChanges($existing, $dto)) {
                return new UpdateResult($existing, false);
            }

            $confirmedAt = $dto->confirmed_at;
            $confirmedBy = $dto->confirmed_by;

            // If transitioning to confirmed, set confirmation metadata
            if ($dto->status === DonationStatus::CONFIRMED->value && $existing->getStatus() !== DonationStatus::CONFIRMED->value) {
                $confirmedAt = $confirmedAt ?? now();
                $confirmedBy = $confirmedBy ?? $dto->updated_by;
            } elseif ($dto->status !== DonationStatus::CONFIRMED->value) {
                // If moving away from confirmed, clear confirmation timestamps
                $confirmedAt = null;
                $confirmedBy = null;
            }

            $entity = DonationEntity::update(
                id: $existing->getId(),
                fund_id: $dto->fund_id,
                buddhist_id: $dto->buddhist_id,
                donor_name: $dto->donor_name,
                donor_phone: $dto->donor_phone,
                donor_email: $dto->donor_email,
                is_anonymous: $dto->is_anonymous,
                amount: $dto->amount,
                currency: $dto->currency,
                payment_method: $dto->payment_method,
                payment_reference: $dto->payment_reference,
                dedication_note: $dto->dedication_note,
                related_event_id: $dto->related_event_id,
                status: $dto->status,
                confirmed_at: $confirmedAt,
                confirmed_by: $confirmedBy,
                receipt_issued: $dto->receipt_issued,
                receipt_url: $dto->receipt_url,
                version: $dto->version,
                updated_by: $dto->updated_by,
                charity_activity_id: $dto->charity_activity_id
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
        return DB::transaction(function () use ($id) {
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
        return DB::transaction(function () use ($id, $userId) {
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
        return DB::transaction(function () use ($id, $status, $userId, $version) {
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

    /**
     * Determine if attributes changed between existing entity and update DTO.
     */
    private function hasChanges(DonationEntity $entity, DonationDTO $dto): bool
    {
        $entityBuddhistId = $entity->getBuddhistId() ? (int) $entity->getBuddhistId() : null;
        $dtoBuddhistId = $dto->buddhist_id ? (int) $dto->buddhist_id : null;

        $entityRelatedEventId = $entity->getRelatedEventId() ? (int) $entity->getRelatedEventId() : null;
        $dtoRelatedEventId = $dto->related_event_id ? (int) $dto->related_event_id : null;

        $entityCharityActivityId = $entity->getCharityActivityId() ? (int) $entity->getCharityActivityId() : null;
        $dtoCharityActivityId = $dto->charity_activity_id ? (int) $dto->charity_activity_id : null;

        return (int) $entity->getFundId() !== (int) $dto->fund_id
            || $entityBuddhistId !== $dtoBuddhistId
            || trim((string) $entity->getDonorName()) !== trim((string) $dto->donor_name)
            || trim((string) $entity->getDonorPhone()) !== trim((string) $dto->donor_phone)
            || trim((string) $entity->getDonorEmail()) !== trim((string) $dto->donor_email)
            || $entity->getIsAnonymous() !== $dto->is_anonymous
            || $entity->getAmount() !== $dto->amount
            || trim((string) $entity->getCurrency()) !== trim((string) $dto->currency)
            || trim((string) $entity->getPaymentMethod()) !== trim((string) $dto->payment_method)
            || trim((string) $entity->getPaymentReference()) !== trim((string) $dto->payment_reference)
            || str_replace(["\r\n", "\r"], "\n", trim((string) $entity->getDedicationNote())) !== str_replace(["\r\n", "\r"], "\n", trim((string) $dto->dedication_note))
            || $entityRelatedEventId !== $dtoRelatedEventId
            || $entityCharityActivityId !== $dtoCharityActivityId
            || trim((string) $entity->getStatus()) !== trim((string) $dto->status)
            || $entity->getReceiptIssued() !== $dto->receipt_issued
            || ($dto->receipt_url !== null && trim((string) $entity->getReceiptUrl()) !== trim((string) $dto->receipt_url));
    }
}
