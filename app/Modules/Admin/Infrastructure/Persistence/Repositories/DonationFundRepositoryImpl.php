<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Donation as DonationModel;
use App\Models\DonationFund as DonationFundModel;
use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use App\Modules\Common\Application\Services\Setting\SystemSettingService;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\ProvidesSoftDeleteStats;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Implementation of DonationFundRepositoryInterface using Eloquent ORM.
 */
class DonationFundRepositoryImpl extends BaseRepository implements DonationFundRepositoryInterface
{
    use ProvidesSoftDeleteStats;

    private const RELATIONS = ['creator', 'updater'];

    public function __construct(
        protected DonationFundModel $model,
    ) {}

    /**
     * @return array<int, DonationFundEntity>
     */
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

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, DonationFundEntity>
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $this->applySearchFilter($query, trim((string) $filters['search']));
        }

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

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
            in_array($sortBy, $allowedSorts, true) ? $sortBy : 'updated_at',
            $sortDir
        );

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (DonationFundModel $model): DonationFundEntity => $this->mapToEntity($model));
    }

    public function findByDisplayOrder(int $displayOrder): ?DonationFundEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('display_order', $displayOrder)
            ->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    public function getTotalActiveFunds(): int
    {
        return $this->countByActiveStatus(true);
    }

    public function getTotalFunds(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedFunds(): int
    {
        return $this->getTotalDeletedData();
    }

    public function getTotalHiddenFunds(): int
    {
        return $this->countByActiveStatus(false);
    }

    public function getDeleteDependencies(int $id): array
    {
        return DonationModel::query()
            ->where('fund_id', $id)
            ->orderByDesc('id')
            ->get(['id', 'donor_name', 'amount'])
            ->map(static fn (DonationModel $donation): array => [
                'id' => (int) $donation->id,
                'title' => trim(($donation->donor_name ?: '#'.$donation->id).' - '.app(SystemSettingService::class)->formatNumber((float) $donation->amount)),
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

        $query->where(function (Builder $subQuery) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $subQuery->where('id', (int) $rawSearch);
            } else {
                $subQuery->whereRaw('1 = 0');
            }

            $subQuery->orWhereRaw('LOWER(fund_name) LIKE ?', [$search])
                ->orWhereRaw("LOWER(COALESCE(slug, '')) LIKE ?", [$search])
                ->orWhereRaw("LOWER(COALESCE(description, '')) LIKE ?", [$search])
                ->orWhereRaw('CAST(display_order AS TEXT) LIKE ?', [$search]);

            $this->applyActiveStatusSearch($subQuery, $rawSearch);
            $this->applyUserRelationSearch($subQuery, 'creator', $search, $rawSearch);
            $this->applyUserRelationSearch($subQuery, 'updater', $search, $rawSearch);
            $this->applyDateSearch($subQuery, $rawSearch);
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
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches) => sprintf('%s-%02d-%02d%s', $matches[3], (int) $matches[2], (int) $matches[1], ! empty($matches[4]) ? ' '.$matches[4] : ''),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches) => sprintf('-%02d-%02d', (int) $matches[2], (int) $matches[1]),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches) => sprintf('%s-%02d', $matches[2], (int) $matches[1]),
            default => null,
        };

        if ($formatted !== null) {
            $pattern = '%'.$formatted.'%';
            $query->orWhereRaw('CAST(created_at AS TEXT) LIKE ?', [$pattern])
                ->orWhereRaw('CAST(updated_at AS TEXT) LIKE ?', [$pattern]);
        }
    }

    private function mapToEntity(DonationFundModel $model): DonationFundEntity
    {
        return new DonationFundEntity(
            id: $model->id,
            slug: $model->slug,
            fundName: $model->fund_name,
            description: $model->description,
            goalAmount: $model->goal_amount !== null ? (float) $model->goal_amount : null,
            raisedAmount: (float) $model->raised_amount,
            startDate: $this->parseCarbon($model->start_date),
            endDate: $this->parseCarbon($model->end_date),
            isActive: (bool) $model->is_active,
            displayOrder: (int) $model->display_order,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by,
            createdName: $model->creator?->name ?? $model->creator?->full_name ?? $model->creator?->username ?? null,
            updatedName: $model->updater?->name ?? $model->updater?->full_name ?? $model->updater?->username ?? null,
        );
    }
}
