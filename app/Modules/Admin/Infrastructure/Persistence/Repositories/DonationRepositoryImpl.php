<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Donation as DonationModel;
use App\Modules\Admin\Application\Contracts\Repositories\DonationRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Eloquent implementation of the DonationRepositoryInterface.
 */
class DonationRepositoryImpl extends BaseRepository implements DonationRepositoryInterface
{
    protected const CONCURRENCY_MESSAGE = 'The record has been updated by another request. Please reload the page and try again.';

    protected DonationModel $model;

    protected DonationQueryHelper $queryHelper;

    /**
     * Standard relationships to eager load across queries to avoid N+1 issues.
     */
    private const RELATIONS = [
        'fund',
        'buddhist',
        'relatedEvent',
        'charityActivity',
        'creator',
        'updater',
        'confirmedBy',
    ];

    public function __construct(DonationModel $model, DonationQueryHelper $queryHelper)
    {
        $this->model = $model;
        $this->queryHelper = $queryHelper;
    }

    /**
     * @return array<int, DonationEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, DonationModel> $models */
        $models = $this->model->query()
            ->with(self::RELATIONS)
            ->with(['creator', 'updater'])
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (DonationModel $model): DonationEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(DonationEntity $entity): DonationEntity
    {
        $data = [
            'fund_id' => $entity->getFundId(),
            'buddhist_id' => $entity->getBuddhistId(),
            'donor_name' => $entity->getDonorName(),
            'donor_phone' => $entity->getDonorPhone(),
            'donor_email' => $entity->getDonorEmail(),
            'is_anonymous' => $entity->getIsAnonymous(),
            'amount' => $entity->getAmount(),
            'currency' => $entity->getCurrency(),
            'payment_method' => $entity->getPaymentMethod(),
            'payment_reference' => $entity->getPaymentReference(),
            'dedication_note' => $entity->getDedicationNote(),
            'related_event_id' => $entity->getRelatedEventId(),
            'charity_activity_id' => $entity->getCharityActivityId(),
            'status' => $entity->getStatus(),
            'confirmed_at' => $entity->getConfirmedAt()?->toDateTimeString(),
            'confirmed_by' => $entity->getConfirmedBy(),
            'receipt_issued' => $entity->getReceiptIssued(),
            'receipt_url' => $entity->getReceiptUrl(),
            'version' => 1,
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $data['id'] = $entity->getId();
        }

        $model = $this->model->create($data);

        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): DonationEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('Donation not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(DonationEntity $entity): DonationEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $entity->getId())
            ->lockForUpdate()
            ->first();

        if ($model === null) {
            throw new NotFoundException('Donation not found with ID: '.$entity->getId());
        }

        $internalId = $model->id;
        $dbVersion = (int) ($model->version ?? 1);
        $expectedVersion = $entity->getVersion();

        // 1. In-memory optimistic lock check
        $this->assertOptimisticLock($dbVersion, $expectedVersion);

        // 2. Atomic database-level optimistic lock check
        $affectedRows = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update([
                'version' => $expectedVersion + 1,
            ]);

        if ($affectedRows === 0) {
            throw new ConcurrencyException(static::CONCURRENCY_MESSAGE);
        }

        // 3. Update model attributes and save to trigger Eloquent lifecycle events for DonationObserver
        $model->fill([
            'fund_id' => $entity->getFundId(),
            'buddhist_id' => $entity->getBuddhistId(),
            'donor_name' => $entity->getDonorName(),
            'donor_phone' => $entity->getDonorPhone(),
            'donor_email' => $entity->getDonorEmail(),
            'is_anonymous' => $entity->getIsAnonymous(),
            'amount' => $entity->getAmount(),
            'currency' => $entity->getCurrency(),
            'payment_method' => $entity->getPaymentMethod(),
            'payment_reference' => $entity->getPaymentReference(),
            'dedication_note' => $entity->getDedicationNote(),
            'related_event_id' => $entity->getRelatedEventId(),
            'charity_activity_id' => $entity->getCharityActivityId(),
            'status' => $entity->getStatus(),
            'confirmed_at' => $entity->getConfirmedAt()?->toDateTimeString(),
            'confirmed_by' => $entity->getConfirmedBy(),
            'receipt_issued' => $entity->getReceiptIssued(),
            'receipt_url' => $entity->getReceiptUrl(),
            'version' => $expectedVersion + 1,
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        $model->save();

        $updatedModel = $this->model->query()
            ->with(self::RELATIONS)
            ->findOrFail($internalId);

        return $this->mapToEntity($updatedModel);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Donation with identifier not found');
        }

        return (bool) $model->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, DonationEntity>
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $this->queryHelper->applySearchFilter($query, (string) $filters['search']);
        }

        $this->queryHelper->applyFilters($query, $filters);
        $this->queryHelper->applySorting($query, $filters);

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (DonationModel $model): DonationEntity => $this->mapToEntity($model));
    }

    /**
     * @return array{total: int, confirmed: int, pending: int, deleted: int, totalConfirmedAmount: float}
     */
    public function getStats(): array
    {
        $row = $this->model->withTrashed()
            ->selectRaw("
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND status = 'confirmed' THEN 1 END) as confirmed,
                COUNT(CASE WHEN deleted_at IS NULL AND status = 'pending' THEN 1 END) as pending,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted,
                COALESCE(SUM(CASE WHEN deleted_at IS NULL AND status = 'confirmed' THEN amount ELSE 0 END), 0) as total_confirmed_amount
            ")
            ->first();

        return [
            'total' => (int) ($row?->total ?? 0),
            'confirmed' => (int) ($row?->confirmed ?? 0),
            'pending' => (int) ($row?->pending ?? 0),
            'deleted' => (int) ($row?->deleted ?? 0),
            'totalConfirmedAmount' => (float) ($row?->total_confirmed_amount ?? 0),
        ];
    }

    public function getTotalDonations(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedDonations(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalPendingDonations(): int
    {
        return $this->model->query()->where('status', DonationStatus::PENDING->value)->count();
    }

    public function getTotalConfirmedDonations(): int
    {
        return $this->model->query()->where('status', DonationStatus::CONFIRMED->value)->count();
    }

    public function getTotalAmountConfirmed(): float
    {
        return (float) $this->model->query()->where('status', DonationStatus::CONFIRMED->value)->sum('amount');
    }

    public function quickStatusUpdate(int $id, string $status, ?int $userId, ?int $expectedVersion = null): DonationEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Donation not found with ID: '.$id);
        }

        $dbVersion = (int) ($model->version ?? 1);
        if ($expectedVersion !== null) {
            $this->assertOptimisticLock($dbVersion, $expectedVersion);
        }

        $newVersion = ($expectedVersion ?? $dbVersion) + 1;

        if ($expectedVersion !== null) {
            $affected = $this->model->query()
                ->where('id', $model->id)
                ->where('version', $expectedVersion)
                ->update(['version' => $newVersion]);

            if ($affected === 0) {
                throw new ConcurrencyException(static::CONCURRENCY_MESSAGE);
            }
        }

        $updates = [
            'status' => $status,
            'updated_by' => $userId,
            'version' => $newVersion,
        ];

        if ($status === DonationStatus::CONFIRMED->value) {
            $updates['confirmed_at'] = now();
            $updates['confirmed_by'] = $userId;
        }

        $model->fill($updates);
        $model->save();
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    /**
     * Map an Eloquent model instance to an immutable Domain Entity.
     */
    private function mapToEntity(DonationModel $model): DonationEntity
    {
        return new DonationEntity(
            id: $model->id,
            fund_id: $model->fund_id,
            buddhist_id: $model->buddhist_id,
            donor_name: $model->donor_name,
            donor_phone: $model->donor_phone,
            donor_email: $model->donor_email,
            is_anonymous: $model->is_anonymous,
            amount: (float) $model->amount,
            currency: $model->currency,
            payment_method: $model->payment_method,
            payment_reference: $model->payment_reference,
            dedication_note: $model->dedication_note,
            related_event_id: $model->related_event_id,
            status: $model->status,
            confirmed_at: $this->parseCarbon($model->confirmed_at),
            confirmed_by: $model->confirmed_by,
            receipt_issued: $model->receipt_issued,
            receipt_url: $model->receipt_url,
            version: (int) ($model->version ?? 1),
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->name ?? $model->creator?->full_name ?? $model->creator?->username ?? null,
            updated_name: $model->updater?->name ?? $model->updater?->full_name ?? $model->updater?->username ?? null,
            fund_name: $model->fund?->fund_name ?? null,
            buddhist_name: $model->buddhist?->full_name ?? null,
            charity_activity_id: $model->charity_activity_id,
            buddhist_phap_danh: $model->buddhist?->phap_danh ?? null,
            event_title: $model->relatedEvent?->title ?? null,
            charity_activity_title: $model->charityActivity?->title ?? null
        );
    }
}
