<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleMenu as TempleMenuModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleMenuRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TempleMenuRepositoryImpl implements TempleMenuRepositoryInterface
{
    protected TempleMenuModel $model;

    public function __construct(TempleMenuModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleMenuEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->with(['creator', 'updater'])
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleMenuModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(TempleMenuEntity $entity): TempleMenuEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'link' => $entity->getLink(),
            'icon' => $entity->getIcon(),
            'target' => $entity->getTarget(),
            'parent_id' => $entity->getParentId(),
            'display_order' => $entity->getDisplayOrder(),
            'depth' => $entity->getDepth(),
            'guard_name' => $entity->getGuardName(),
            'visibility' => $entity->getVisibility(),
            'type' => $entity->getType(),
            'reference_id' => $entity->getReferenceId(),
            'is_active' => $entity->getIsActive(),
            'is_system' => $entity->getIsSystem(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findByCode(string $code): TempleMenuEntity
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('TempleMenu not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleMenuEntity $entity): TempleMenuEntity
    {
        $model = $this->model->query()->where('code', $entity->getCode())->firstOrFail();
        $model->fill([
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'link' => $entity->getLink(),
            'icon' => $entity->getIcon(),
            'target' => $entity->getTarget(),
            'parent_id' => $entity->getParentId(),
            'display_order' => $entity->getDisplayOrder(),
            'depth' => $entity->getDepth(),
            'guard_name' => $entity->getGuardName(),
            'visibility' => $entity->getVisibility(),
            'type' => $entity->getType(),
            'reference_id' => $entity->getReferenceId(),
            'is_active' => $entity->getIsActive(),
            'is_system' => $entity->getIsSystem(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleMenu with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleMenuModel $m): TempleMenuEntity
    {
        $title = is_array($m->title) ? ($m->title['vi'] ?? json_encode($m->title)) : $m->title;

        return new TempleMenuEntity(
            id: $m->id,
            code: $m->code,
            title: $title, // Dùng biến đã xử lý thành string
            slug: $m->slug,
            link: $m->link,
            icon: $m->icon,
            target: $m->target,
            parent_id: $m->parent_id,
            display_order: $m->display_order,
            depth: $m->depth,
            guard_name: $m->guard_name,
            visibility: $m->visibility,
            type: $m->type,
            reference_id: $m->reference_id,
            is_active: $m->is_active,
            is_system: $m->is_system,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator->username ?? null,
            created_code: $m->creator->code ?? null,
            updated_name: $m->updater->username ?? null,
            updated_code: $m->updater->code ?? null
        );
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        // Search logic
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('link', 'like', "%{$search}%");
            });
        }

        // Sorting logic
        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = $filters['sort_dir'] ?? 'asc';

        $allowedSorts = [
            'id', 'code', 'title', 'slug', 'link', 'display_order',
            'depth', 'guard_name', 'visibility', 'type', 'is_active',
            'is_system', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (TempleMenuModel $m) => $this->mapToEntity($m));
    }
}
