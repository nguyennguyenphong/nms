<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleMenu as TempleMenuModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleMenuRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;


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
        /** @var Collection<int, TempleMenuModel> $models */
        $models = $this->model->query()->with(['creator', 'updater'])->orderByDesc('updated_at')->get();

        return $models
            ->map(fn (TempleMenuModel $model): TempleMenuEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(TempleMenuEntity $entity): TempleMenuEntity
    {
        $model = $this->model->create([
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

    public function findById(int $id): TempleMenuEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleMenu not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleMenuEntity $entity): TempleMenuEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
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

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleMenu with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleMenuModel $m): TempleMenuEntity
    {
        $title = is_array($m->title)
            ? $m->title
            : ['vi' => (string) $m->getRawOriginal('title')];

        return new TempleMenuEntity(
            id: $m->id,
            title: $title,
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
            updated_name: $m->updater->username ?? null,
        );
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        // Search logic
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where(function ($idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('link', 'like', "%{$search}%");
            });
        }

        // Sorting logic
        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = $filters['sort_dir'] ?? 'asc';

        $allowedSorts = [
            'id', 'id', 'title', 'slug', 'link', 'display_order',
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
