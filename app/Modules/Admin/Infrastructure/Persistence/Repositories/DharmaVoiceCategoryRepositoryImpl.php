<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\DharmaVoiceCategory as DharmaVoiceCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Collection;


class DharmaVoiceCategoryRepositoryImpl implements DharmaVoiceCategoryRepositoryInterface
{
    private const RELATIONS = ['creator', 'updater'];

    protected DharmaVoiceCategoryModel $model;

    public function __construct(DharmaVoiceCategoryModel $model)
    {
        $this->model = $model;
    }

    public function getAll(bool $onlyActive = false): array
    {
        /** @var Collection<int, DharmaVoiceCategoryModel> $models */
        $models = $this->model->query()->with(self::RELATIONS)->orderByDesc('updated_at')->get();

        if ($onlyActive) {
            $models->where('is_active', true);
        }

        return $models
            ->map(fn (DharmaVoiceCategoryModel $model): DharmaVoiceCategoryEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function getActive(): array
    {
        /** @var Collection<int, DharmaVoiceCategoryModel> $models */
        $models = $this->model->query()
            ->with(self::RELATIONS)
            ->where('is_active', true)
            ->orderByDesc('updated_at')
            ->get();
        
        return $models
            ->map(fn (DharmaVoiceCategoryModel $model): DharmaVoiceCategoryEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(DharmaVoiceCategoryEntity $entity): DharmaVoiceCategoryEntity
    {
        $attributes = [
            'dharma_category_name' => $entity->getDharmaCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
            'version' => 1,
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): DharmaVoiceCategoryEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('DharmaVoiceCategory not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function findByDisplayOrder(int $displayOrder): ?DharmaVoiceCategoryEntity
    {
        $m = $this->model->query()->with(self::RELATIONS)->where('display_order', $displayOrder)->first();

        return $m ? $this->mapToEntity($m) : null;
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) $this->model->query()->max('display_order');
    }

    public function update(DharmaVoiceCategoryEntity $entity): DharmaVoiceCategoryEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('DharmaVoiceCategory not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $model->fill([
            'dharma_category_name' => $entity->getDharmaCategoryName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
            'version' => $dbVersion + 1,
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
            throw new NotFoundException('DharmaVoiceCategory with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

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
                    ->orWhere('dharma_category_name', 'like', $search)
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
            'id', 'id', 'dharma_category_name', 'display_order', 'is_active', 'created_at', 'updated_at', 'created_by', 'updated_by',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);
        $page = (int) ($filters['page'] ?? 1);

        return $query->paginate($perPage, ['*'], 'page', $page > 0 ? $page : 1)
            ->through(fn (DharmaVoiceCategoryModel $m) => $this->mapToEntity($m));
    }

    public function getTotalCategories(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalActiveCategories(): int
    {
        return $this->model->query()->where('is_active', true)->count();
    }

    public function getTotalDeletedCategories(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenCategories(): int
    {
        return $this->model->query()->where('is_active', false)->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->getTotalDeletedCategories();
    }

    public function getTotalHiddenData(): int
    {
        return $this->getTotalHiddenCategories();
    }

    private function mapToEntity(DharmaVoiceCategoryModel $m): DharmaVoiceCategoryEntity
    {
        return new DharmaVoiceCategoryEntity(
            id: $m->id,
            dharma_category_name: $m->dharma_category_name,
            slug: $m->slug,
            description: $m->description,
            display_order: $m->display_order,
            is_active: $m->is_active ? true : false,
            version: $m->version ?? 1,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->username ?? $m->creator?->id ?? '-',
            updated_name: $m->updater?->username ?? $m->updater?->id ?? '-',
        );
    }
}
