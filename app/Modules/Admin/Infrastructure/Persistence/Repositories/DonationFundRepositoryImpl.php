<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\DonationFund as DonationFundModel;
use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Collection;


/**
 * Implementation of DonationFundRepositoryInterface using Eloquent ORM.
 */
class DonationFundRepositoryImpl implements DonationFundRepositoryInterface
{
    protected DonationFundModel $model;

    /**
     * Create a new DonationFundRepositoryImpl instance.
     *
     * @param  DonationFundModel  $model  Eloquent model instance.
     */
    public function __construct(DonationFundModel $model)
    {
        $this->model = $model;
    }

    /**
     * Get all active donation funds sorted by display order.
     *
     * @return DonationFundEntity[]
     */
    public function getAll(): array
    {
        /** @var Collection<int, DonationFundModel> $models */
        $models = $this->model->query()
            ->with(['creator', 'updater'])
            ->orderByDesc('updated_at')
            ->get();
        
        return $models
            ->map(fn (DonationFundModel $model): DonationFundEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    /**
     * Create a new donation fund record in the database.
     *
     * @param  DonationFundEntity  $entity  Domain entity containing creation data.
     * @return DonationFundEntity Created domain entity.
     */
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

        return $this->mapToEntity($model);
    }

    /**
     * Find a donation fund by ID.
     *
     * @param  int  $id  Unique fund identifier.
     *
     * @throws NotFoundException If fund does not exist.
     */
    public function findById(int $id): DonationFundEntity
    {
        $model = $this->model->query()->with(['creator', 'updater'])->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('DonationFund not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    /**
     * Update an existing donation fund entity.
     *
     * @param  DonationFundEntity  $entity  Domain entity containing update data.
     * @return DonationFundEntity Updated domain entity.
     */
    public function update(DonationFundEntity $entity): DonationFundEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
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

        return $this->findById($model->id);
    }

    /**
     * Soft delete a donation fund by code.
     * Executes via Eloquent model to fire observer events for activity logging.
     *
     * @param  int  $id  Unique fund identifier.
     * @return bool True if deleted successfully.
     *
     * @throws NotFoundException If fund does not exist.
     */
    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('DonationFund with identifier not found');
        }

        return (bool) $model->delete();
    }

    /**
     * Get paginated donation funds with search and sorting filters.
     *
     * @param  array  $filters  Query parameters for filtering and pagination.
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $rawSearch = trim((string) $filters['search']);
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
            $search = '%'.$escapedSearch.'%';

            $query->where(function ($q) use ($search, $rawSearch) {
                $q->where(function ($idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('fund_name', 'like', $search)
                    ->orWhere('slug', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('display_order', 'like', $search)
                    ->orWhere('created_at', 'like', $search)
                    ->orWhere('updated_at', 'like', $search);

                $normalized = Str::lower($rawSearch);
                $ascii = Str::ascii($normalized);

                if (str_contains($normalized, 'hiển') || str_contains($ascii, 'hien') || str_contains($ascii, 'active')) {
                    $q->orWhere('is_active', true);
                } elseif (str_contains($normalized, 'ẩn') || $ascii === 'an' || str_contains($ascii, 'inactive') || str_contains($ascii, 'hidden')) {
                    $q->orWhere('is_active', false);
                }

                $q->orWhereHas('creator', function ($creatorQuery) use ($search) {
                    $creatorQuery->where('username', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('phone', 'like', $search)
                        ->orWhere(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        });
                });

                $q->orWhereHas('updater', function ($updaterQuery) use ($search) {
                    $updaterQuery->where('username', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('phone', 'like', $search)
                        ->orWhere(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        });
                });

                try {
                    if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $year = $matches[3];
                        $time = ! empty($matches[4]) ? ' '.$matches[4] : '';
                        $formattedDate = "{$year}-{$month}-{$day}{$time}";

                        $q->orWhere('created_at', 'like', '%'.$formattedDate.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedDate.'%');
                    } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $formattedDm = "-{$month}-{$day}";

                        $q->orWhere('created_at', 'like', '%'.$formattedDm.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedDm.'%');
                    }
                } catch (\Throwable) {
                    // Ignore date parsing errors
                }
            });
        }

        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = $filters['sort_dir'] ?? 'asc';

        $allowedSorts = ['id', 'id', 'slug', 'fund_name', 'description', 'goal_amount', 'raised_amount', 'start_date', 'end_date', 'is_active', 'display_order', 'created_by', 'updated_by', 'created_at', 'updated_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (DonationFundModel $m) => $this->mapToEntity($m));
    }

    /**
     * Find a donation fund by display order sequence.
     *
     * @param  int  $displayOrder  Display order rank.
     */
    public function findByDisplayOrder(int $displayOrder): ?DonationFundEntity
    {
        $m = $this->model->query()->with(['creator', 'updater'])->where('display_order', $displayOrder)->first();

        return $m ? $this->mapToEntity($m) : null;
    }

    /**
     * Get total active donation funds count.
     */
    public function getTotalActiveFunds(): int
    {
        return $this->model->query()->where('is_active', true)->count();
    }

    /**
     * Get total count of donation funds.
     */
    public function getTotalFunds(): int
    {
        return $this->model->query()->count();
    }

    /**
     * Get total soft deleted donation funds count.
     */
    public function getTotalDeletedFunds(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    /**
     * Get total inactive/hidden donation funds count.
     */
    public function getTotalHiddenFunds(): int
    {
        return $this->model->query()->where('is_active', false)->count();
    }

    /**
     * Get maximum display order value.
     */
    public function getMaxDisplayOrder(): int
    {
        return (int) ($this->model->query()->max('display_order') ?? 0);
    }

    /**
     * Map Eloquent model instance to domain entity.
     *
     * @param  DonationFundModel  $m  Model instance.
     * @return DonationFundEntity Domain entity.
     */
    private function mapToEntity(DonationFundModel $m): DonationFundEntity
    {
        return new DonationFundEntity(
            id: $m->id,
            slug: $m->slug,
            fund_name: $m->fund_name,
            description: $m->description,
            goal_amount: $m->goal_amount,
            raised_amount: $m->raised_amount,
            start_date: $m->start_date ? Carbon::parse($m->start_date) : null,
            end_date: $m->end_date ? Carbon::parse($m->end_date) : null,
            is_active: $m->is_active,
            display_order: $m->display_order,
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
