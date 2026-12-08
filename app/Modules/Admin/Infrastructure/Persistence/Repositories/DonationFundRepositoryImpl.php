<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Donation as DonationModel;
use App\Models\DonationFund as DonationFundModel;
use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Implementation of DonationFundRepositoryInterface using Eloquent ORM.
 */
class DonationFundRepositoryImpl implements DonationFundRepositoryInterface
{
    private const RELATIONS = ['creator', 'updater'];

    public function __construct(
        protected DonationFundModel $model,
    ) {}

    public function getAll(): array
    {
        return $this->model->query()
            ->with(self::RELATIONS)
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn (DonationFundModel $model): DonationFundEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(DonationFundEntity $entity): DonationFundEntity
    {
        $payload = [
            'fund_name' => $entity->getFundName(),
            'description' => $entity->getDescription(),
            'goal_amount' => $entity->getGoalAmount(),
            'raised_amount' => $entity->getRaisedAmount(),
            'start_date' => $entity->getStartDate()?->toDateString(),
            'end_date' => $entity->getEndDate()?->toDateString(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $payload['id'] = $entity->getId();
        }

        if (! empty($entity->getSlug())) {
            $payload['slug'] = $entity->getSlug();
        }

        $model = $this->model->create($payload);
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): DonationFundEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('DonationFund not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(DonationFundEntity $entity): DonationFundEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->first();
        if ($model === null) {
            throw new NotFoundException('DonationFund not found with ID: '.$entity->getId());
        }

        $model->fill([
            'slug' => $entity->getSlug(),
            'fund_name' => $entity->getFundName(),
            'description' => $entity->getDescription(),
            'goal_amount' => $entity->getGoalAmount(),
            'raised_amount' => $entity->getRaisedAmount(),
            'start_date' => $entity->getStartDate()?->toDateString(),
            'end_date' => $entity->getEndDate()?->toDateString(),
            'is_active' => $entity->getIsActive(),
            'display_order' => $entity->getDisplayOrder(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('DonationFund with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $this->applySearchFilter($query, trim((string) $filters['search']));
        }

        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = ($filters['sort_dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

        $allowedSorts = [
            'id',
            'slug',
            'fund_name',
            'description',
            'goal_amount',
            'raised_amount',
            'start_date',
            'end_date',
            'is_active',
            'display_order',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at',
        ];

        $query->orderBy(
            in_array($sortBy, $allowedSorts, true) ? $sortBy : 'display_order',
            $sortDir
        );

        $perPage = max(1, (int) ($filters['per_page'] ?? 10));
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (DonationFundModel $m): DonationFundEntity => $this->mapToEntity($m));
    }

    public function findByDisplayOrder(int $displayOrder): ?DonationFundEntity
    {
        $m = $this->model->query()
            ->with(self::RELATIONS)
            ->where('display_order', $displayOrder)
            ->first();

        return $m ? $this->mapToEntity($m) : null;
    }

    public function getStats(): array
    {
        $row = $this->model->withTrashed()
            ->selectRaw('
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND is_active = true THEN 1 END) as active,
                COUNT(CASE WHEN deleted_at IS NULL AND is_active = false THEN 1 END) as hidden,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted
            ')
            ->first();

        return [
            'total' => (int) ($row?->total ?? 0),
            'active' => (int) ($row?->active ?? 0),
            'hidden' => (int) ($row?->hidden ?? 0),
            'deleted' => (int) ($row?->deleted ?? 0),
        ];
    }

    public function getTotalActiveFunds(): int
    {
        return $this->model->query()->where('is_active', true)->count();
    }

    public function getTotalFunds(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedFunds(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenFunds(): int
    {
        return $this->model->query()->where('is_active', false)->count();
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) ($this->model->query()->max('display_order') ?? 0);
    }

    public function getDeleteDependencies(int $id): array
    {
        return DonationModel::query()
            ->where('fund_id', $id)
            ->orderByDesc('id')
            ->get(['id', 'donor_name', 'amount'])
            ->map(static fn (DonationModel $donation): array => [
                'id' => (int) $donation->id,
                'title' => trim(($donation->donor_name ?: '#'.$donation->id).' - '.number_format((float) $donation->amount, 0, ',', '.')),
            ])
            ->values()
            ->all();
    }

    public function cascadeDeleteDonations(int $id): void
    {
        DonationModel::query()
            ->where('fund_id', $id)
            ->get()
            ->each(static fn (DonationModel $donation): ?bool => $donation->delete());
    }

    private function applySearchFilter(Builder $query, string $rawSearch): void
    {
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], Str::lower($rawSearch));
        $search = '%'.$escapedSearch.'%';

        $query->where(function (Builder $q) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $q->where('id', (int) $rawSearch);
            } else {
                $q->whereRaw('1 = 0');
            }

            $q->orWhereRaw('LOWER(fund_name) LIKE ?', [$search])
                ->orWhereRaw("LOWER(COALESCE(slug, '')) LIKE ?", [$search])
                ->orWhereRaw("LOWER(COALESCE(description, '')) LIKE ?", [$search])
                ->orWhereRaw('CAST(display_order AS TEXT) LIKE ?', [$search]);

            $this->applyActiveStatusSearch($q, $rawSearch);
            $this->applyUserRelationSearch($q, 'creator', $search, $rawSearch);
            $this->applyUserRelationSearch($q, 'updater', $search, $rawSearch);
            $this->applyDateSearch($q, $rawSearch);
        });
    }

    private function applyActiveStatusSearch(Builder $query, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        if (str_contains($normalized, 'hiển') || str_contains($ascii, 'hien') || str_contains($ascii, 'active')) {
            $query->orWhere('is_active', true);

            return;
        }

        if (str_contains($normalized, 'ẩn') || $ascii === 'an' || str_contains($ascii, 'inactive') || str_contains($ascii, 'hidden')) {
            $query->orWhere('is_active', false);
        }
    }

    private function applyUserRelationSearch(Builder $query, string $relation, string $search, string $rawSearch): void
    {
        $query->orWhereHas($relation, function (Builder $userQuery) use ($search, $rawSearch): void {
            $userQuery->whereRaw("LOWER(COALESCE(username, '')) LIKE ?", [$search])
                ->orWhereRaw("LOWER(COALESCE(email, '')) LIKE ?", [$search])
                ->orWhereRaw("LOWER(COALESCE(phone, '')) LIKE ?", [$search]);

            if (is_numeric($rawSearch)) {
                $userQuery->orWhere('id', (int) $rawSearch);
            }
        });
    }

    private function applyDateSearch(Builder $query, string $rawSearch): void
    {
        $formatted = match (true) {
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $m) => sprintf('%s-%02d-%02d%s', $m[3], (int) $m[2], (int) $m[1], ! empty($m[4]) ? ' '.$m[4] : ''),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $m) => sprintf('-%02d-%02d', (int) $m[2], (int) $m[1]),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $m) => sprintf('%s-%02d', $m[2], (int) $m[1]),
            default => null,
        };

        if ($formatted !== null) {
            $pattern = '%'.$formatted.'%';
            $query->orWhereRaw('CAST(created_at AS TEXT) LIKE ?', [$pattern])
                ->orWhereRaw('CAST(updated_at AS TEXT) LIKE ?', [$pattern]);
        }
    }

    private function mapToEntity(DonationFundModel $m): DonationFundEntity
    {
        return new DonationFundEntity(
            id: $m->id,
            slug: $m->slug,
            fund_name: $m->fund_name,
            description: $m->description,
            goal_amount: $m->goal_amount !== null ? (float) $m->goal_amount : null,
            raised_amount: (float) $m->raised_amount,
            start_date: $m->start_date ? Carbon::parse($m->start_date) : null,
            end_date: $m->end_date ? Carbon::parse($m->end_date) : null,
            is_active: (bool) $m->is_active,
            display_order: (int) $m->display_order,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->name ?? $m->creator?->full_name ?? $m->creator?->username ?? null,
            updated_name: $m->updater?->name ?? $m->updater?->full_name ?? $m->updater?->username ?? null,
        );
    }
}
