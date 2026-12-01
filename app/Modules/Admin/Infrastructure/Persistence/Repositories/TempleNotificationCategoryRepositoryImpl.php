<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNotificationCategory as TempleNotificationCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TempleNotificationCategoryRepositoryImpl implements TempleNotificationCategoryRepositoryInterface
{
    protected TempleNotificationCategoryModel $model;

    public function __construct(TempleNotificationCategoryModel $model)
    {
        $this->model = $model;
    }

    public function getAll(bool $onlyActive = false): array
    {
        $query = $this->model->query();

        if ($onlyActive) {
            $query->where('is_active', true);
        }

        return $query
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleNotificationCategoryModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function getActive(): array
    {
        return $this->getAll(true);
    }

    public function create(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity
    {
        $attributes = [
            'parent_id' => $entity->getParentId(),
            'notification_category_name' => $entity->getNotificationCategoryName(),
            'slug' => $entity->getSlug(),
            'icon' => $entity->getIcon(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'version' => $entity->getVersion() ?: 1,
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleNotificationCategoryEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater', 'parent'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNotificationCategory not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleNotificationCategoryEntity $entity): TempleNotificationCategoryEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater'])
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNotificationCategory not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $model->fill([
            'parent_id' => $entity->getParentId(),
            'notification_category_name' => $entity->getNotificationCategoryName(),
            'slug' => $entity->getSlug(),
            'icon' => $entity->getIcon(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
            'updated_by' => $entity->getUpdatedBy(),
            'version' => $expectedVersion + 1,
            'updated_at' => now(),
        ]);
        $model->save();
        $model->loadMissing(['creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleNotificationCategory with identifier not found');
        }

        return (bool) $model->delete();
    }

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
                    ->orWhere('notification_category_name', 'like', $search)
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
                    } elseif (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches)) {
                        $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $year = $matches[2];
                        $formattedMy = "{$year}-{$month}";

                        $q->orWhere('created_at', 'like', '%'.$formattedMy.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedMy.'%');
                    }
                } catch (\Throwable) {
                }
            });
        }

        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = $filters['sort_dir'] ?? 'asc';

        $allowedSorts = [
            'id', 'id', 'notification_category_name', 'display_order', 'is_active', 'created_at', 'updated_at', 'created_by', 'updated_by',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);
        $page = (int) ($filters['page'] ?? 1);

        return $query->paginate($perPage, ['*'], 'page', $page > 0 ? $page : 1)
            ->through(fn (TempleNotificationCategoryModel $m) => $this->mapToEntity($m));
    }

    public function findByDisplayOrder(int $displayOrder): ?TempleNotificationCategoryEntity
    {
        $model = $this->model->query()->with(['creator', 'updater', 'parent'])->where('display_order', $displayOrder)->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    public function getAvailableParents(?int $excludeId = null): array
    {
        $query = $this->model->query()
            ->with(['creator', 'updater', 'parent'])
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('parent_id')
                    ->orWhereIn('parent_id', $this->model->newQuery()->whereNull('parent_id')->select('id'));
            })
            ->orderBy('display_order', 'asc');

        if ($excludeId !== null) {
            $excludedIds = [$excludeId];
            $parentIds = [$excludeId];

            while ($parentIds !== []) {
                $childIds = $this->model->newQuery()
                    ->whereIn('parent_id', $parentIds)
                    ->pluck('id')
                    ->all();
                $parentIds = array_values(array_diff($childIds, $excludedIds));
                $excludedIds = array_merge($excludedIds, $parentIds);
            }

            $query->whereNotIn('id', $excludedIds);
        }

        return $query->get()
            ->map(fn (TempleNotificationCategoryModel $model) => $this->mapToEntity($model))
            ->all();
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) ($this->model->query()->max('display_order') ?? 0);
    }

    public function getTotalTempleNotificationCategory(): int
    {
        return $this->model->query()->count();
    }

    public function getActiveTempleNotificationCategory(): int
    {
        return $this->model->query()->where('is_active', true)->count();
    }

    public function getInActiveTempleNotificationCategory(): int
    {
        return $this->model->query()->where('is_active', false)->count();
    }

    public function getHiddenTempleNotificationCategory(): int
    {
        return $this->model->query()->where('is_active', false)->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->query()->onlyTrashed()->count();
    }

    private function mapToEntity(TempleNotificationCategoryModel $m): TempleNotificationCategoryEntity
    {
        return new TempleNotificationCategoryEntity(
            id: $m->id,
            parent_id: $m->parent_id,
            notification_category_name: $m->notification_category_name,
            slug: $m->slug,
            icon: $m->icon,
            description: $m->description,
            display_order: $m->display_order,
            version: $m->version ?? 1,
            is_active: $m->is_active ? true : false,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->username ?? $m->creator?->id,
            updated_name: $m->updater?->username ?? $m->updater?->id,
            parent_name: $m->parent?->notification_category_name ?? null
        );
    }
}
