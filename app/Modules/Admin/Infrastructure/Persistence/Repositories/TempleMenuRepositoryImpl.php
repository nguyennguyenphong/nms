<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleMenu as TempleMenuModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleMenuRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleMenu as TempleMenuEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleMenuRepositoryImpl extends BaseRepository implements TempleMenuRepositoryInterface
{
    public function __construct(
        protected TempleMenuModel $model
    ) {}

    /**
     * @return array<int, TempleMenuEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleMenuModel> $models */
        $models = $this->model->query()->with(['creator', 'updater'])->orderByDesc('updated_at')->get();

        return $models
            ->map(fn (TempleMenuModel $model): TempleMenuEntity => $this->mapToEntity($model))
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

    private function mapToEntity(TempleMenuModel $model): TempleMenuEntity
    {
        $title = is_array($model->title)
            ? $model->title
            : ['vi' => (string) $model->getRawOriginal('title')];

        return new TempleMenuEntity(
            id: $model->id,
            title: $title,
            slug: $model->slug,
            link: $model->link,
            icon: $model->icon,
            target: $model->target,
            parent_id: $model->parent_id,
            display_order: $model->display_order,
            depth: $model->depth,
            guard_name: $model->guard_name,
            visibility: $model->visibility,
            type: $model->type,
            reference_id: $model->reference_id,
            is_active: $model->is_active,
            is_system: $model->is_system,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator->username ?? null,
            updated_name: $model->updater->username ?? null,
        );
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        // Search logic
        if (! empty($filters['search'])) {
            $search = (string) $filters['search'];
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where(function ($idQuery) use ($search): void {
                    $searchId = trim($search, '%');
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
            'id', 'title', 'slug', 'link', 'display_order',
            'depth', 'guard_name', 'visibility', 'type', 'is_active',
            'is_system', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (TempleMenuModel $model): TempleMenuEntity => $this->mapToEntity($model));
    }
}
