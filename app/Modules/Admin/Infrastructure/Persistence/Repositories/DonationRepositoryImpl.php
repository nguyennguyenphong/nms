<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Donation as DonationModel;
use App\Modules\Admin\Application\Contracts\Repositories\DonationRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Eloquent implementation of the DonationRepositoryInterface.
 */
class DonationRepositoryImpl implements DonationRepositoryInterface
{
    protected DonationModel $model;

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

    public function __construct(DonationModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return DonationEntity[]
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
            ->map(fn (DonationModel $model): DonationEntity => $this->mapToEntity($model)
            )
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
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('Donation not found with ID: '.$entity->getId());
        }

        $internalId = $model->id;
        $dbVersion = (int) ($model->version ?? 1);
        $expectedVersion = $entity->getVersion();

        // 1. In-memory optimistic lock check
        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
        }

        // 2. Atomic database-level optimistic lock check
        $affectedRows = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update([
                'version' => $expectedVersion + 1,
            ]);

        if ($affectedRows === 0) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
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

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $rawSearch = trim((string) $filters['search']);
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], Str::lower($rawSearch));
            $search = '%'.$escapedSearch.'%';

            $query->where(function ($q) use ($search, $rawSearch): void {
                if (is_numeric($rawSearch)) {
                    $q->where('id', (int) $rawSearch);
                } else {
                    $q->whereRaw('LOWER(donor_name) LIKE ?', [$search])
                        ->orWhereRaw('LOWER(COALESCE(donor_phone, \'\')) LIKE ?', [$search])
                        ->orWhereRaw('LOWER(COALESCE(donor_email, \'\')) LIKE ?', [$search])
                        ->orWhereRaw('LOWER(COALESCE(payment_reference, \'\')) LIKE ?', [$search]);
                }
            });
        }

        if (! empty($filters['fund_id'])) {
            $query->where('fund_id', (int) $filters['fund_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['payment_method'])) {
            $query->where('payment_method', (string) $filters['payment_method']);
        }

        if (! empty($filters['charity_activity_id'])) {
            $query->where('charity_activity_id', (int) $filters['charity_activity_id']);
        }

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = [
            'id',
            'donor_name',
            'amount',
            'payment_method',
            'status',
            'confirmed_at',
            'created_at',
            'updated_at',
        ];

        $query->orderBy(
            in_array($sortBy, $allowedSorts, true) ? $sortBy : 'updated_at',
            $sortDir
        );

        $perPage = max(1, (int) ($filters['per_page'] ?? 10));
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (DonationModel $m): DonationEntity => $this->mapToEntity($m));
    }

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
        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
        }

        $newVersion = ($expectedVersion ?? $dbVersion) + 1;

        if ($expectedVersion !== null) {
            $affected = $this->model->query()
                ->where('id', $model->id)
                ->where('version', $expectedVersion)
                ->update(['version' => $newVersion]);

            if ($affected === 0) {
                throw new ConcurrencyException(
                    'The record has been updated by another request. Please reload the page and try again.'
                );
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
    private function mapToEntity(DonationModel $m): DonationEntity
    {
        return new DonationEntity(
            id: $m->id,
            fund_id: $m->fund_id,
            buddhist_id: $m->buddhist_id,
            donor_name: $m->donor_name,
            donor_phone: $m->donor_phone,
            donor_email: $m->donor_email,
            is_anonymous: $m->is_anonymous,
            amount: (float) $m->amount,
            currency: $m->currency,
            payment_method: $m->payment_method,
            payment_reference: $m->payment_reference,
            dedication_note: $m->dedication_note,
            related_event_id: $m->related_event_id,
            status: $m->status,
            confirmed_at: $m->confirmed_at ? Carbon::parse($m->confirmed_at) : null,
            confirmed_by: $m->confirmed_by,
            receipt_issued: $m->receipt_issued,
            receipt_url: $m->receipt_url,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->name ?? $m->creator?->full_name ?? $m->creator?->username ?? null,
            updated_name: $m->updater?->name ?? $m->updater?->full_name ?? $m->updater?->username ?? null,
            fund_name: $m->fund?->fund_name ?? null,
            buddhist_name: $m->buddhist?->full_name ?? null,
            charity_activity_id: $m->charity_activity_id,
            buddhist_phap_danh: $m->buddhist?->phap_danh ?? null,
            event_title: $m->relatedEvent?->title ?? null,
            charity_activity_title: $m->charityActivity?->title ?? null
        );
    }
}
