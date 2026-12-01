<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleScriptureCategory as TempleScriptureCategoryModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TempleScriptureCategoryRepositoryImpl implements TempleScriptureCategoryRepositoryInterface
{
    protected TempleScriptureCategoryModel $model;

    public function __construct(TempleScriptureCategoryModel $model)
    {
        $this->model = $model;
    }

    public function getAll(): array
    {
        return $this->model->query()
            ->with(['creator', 'updater', 'parent'])
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleScriptureCategoryModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(TempleScriptureCategoryEntity $entity): TempleScriptureCategoryEntity
    {
        $data = [
            'parent_id' => $entity->getParentId(),
            'scripture_category_name' => $entity->getScriptureCategoryName(),
            'slug' => $entity->getSlug(),
            'icon' => $entity->getIcon(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $data['id'] = $entity->getId();
        }

        $model = $this->model->create($data);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleScriptureCategoryEntity
    {
        $model = $this->model->query()
            ->with(['creator', 'updater', 'parent'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleScriptureCategory not found by code: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleScriptureCategoryEntity $entity): TempleScriptureCategoryEntity
    {
        $model = $this->model->query()
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleScriptureCategory not found by code: '.$entity->getId());
        }

        $dbVersion = (int) $model->version;
        $expectedVersion = $entity->getVersion();

        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
        }

        $model->fill([
            'parent_id' => $entity->getParentId(),
            'scripture_category_name' => $entity->getScriptureCategoryName(),
            'slug' => $entity->getSlug(),
            'icon' => $entity->getIcon(),
            'description' => $entity->getDescription(),
            'display_order' => $entity->getDisplayOrder(),
            'is_active' => $entity->getIsActive(),
            'updated_by' => $entity->getUpdatedBy(),
            'version' => $dbVersion + 1,
        ]);
        $model->save();
        $model->loadMissing(['creator', 'updater', 'parent']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleScriptureCategory with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater', 'parent']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where(function ($idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('scripture_category_name', 'like', "%{$search}%");
            });
        }

        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = $filters['sort_dir'] ?? 'asc';

        $allowedSorts = [
            'id', 'id', 'scripture_category_name', 'display_order', 'is_active', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (TempleScriptureCategoryModel $m) => $this->mapToEntity($m));
    }

    public function findByDisplayOrder(int $displayOrder): ?TempleScriptureCategoryEntity
    {
        $model = $this->model->query()->with(['creator', 'updater', 'parent'])->where('display_order', $displayOrder)->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) ($this->model->query()->max('display_order') ?? 0);
    }

    public function getTotalCategories(): int
    {
        return $this->model->query()->count();
    }

    public function getActiveTempleScriptureCategory(): int
    {
        return $this->model->query()->where('is_active', 1)->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('is_active', 0)->count();
    }

    private function mapToEntity(TempleScriptureCategoryModel $m): TempleScriptureCategoryEntity
    {
        return new TempleScriptureCategoryEntity(
            id: $m->id,
            parent_id: $m->parent_id,
            scripture_category_name: $m->scripture_category_name,
            slug: $m->slug,
            icon: $m->icon,
            description: $m->description,
            display_order: $m->display_order,
            version: (int) ($m->version ?? 1),
            is_active: (int) $m->is_active,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->name ?? $m->creator?->full_name ?? $m->creator?->username ?? null,
            updated_name: $m->updater?->name ?? $m->updater?->full_name ?? $m->updater?->username ?? null,
            parent_name: $m->parent?->scripture_category_name ?? null
        );
    }
}
