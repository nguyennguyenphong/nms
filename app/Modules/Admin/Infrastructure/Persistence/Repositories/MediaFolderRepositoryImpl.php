<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleMediaFolder as TempleMediaFolderModel;
use App\Modules\Admin\Application\Contracts\Repositories\MediaFolderRepositoryInterface;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MediaFolderRepositoryImpl implements MediaFolderRepositoryInterface
{
    protected TempleMediaFolderModel $model;

    public function __construct(TempleMediaFolderModel $model)
    {
        $this->model = $model;
    }

    /** @return MediaFolderEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, TempleMediaFolderModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleMediaFolderModel $model): MediaFolderEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(MediaFolderEntity $entity): MediaFolderEntity
    {
        $model = $this->model->create([
            'parent_id' => $entity->getParentId(),
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'path' => $entity->getPath(),
            'description' => $entity->getDescription(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): MediaFolderEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('MediaFolder not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(MediaFolderEntity $entity): MediaFolderEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'parent_id' => $entity->getParentId(),
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'path' => $entity->getPath(),
            'description' => $entity->getDescription(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('MediaFolder with identifier not found');
        }

        return true;
    }

    public function findBySlug(string $slug): ?MediaFolderEntity
    {
        $model = $this->model->query()->where('slug', $slug)->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where(function ($idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'id', 'name', 'slug', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (TempleMediaFolderModel $m) => $this->mapToEntity($m));
    }

    private function mapToEntity(TempleMediaFolderModel $m): MediaFolderEntity
    {
        return new MediaFolderEntity(
            id: $m->id,
            parent_id: $m->parent_id,
            name: $m->name,
            slug: $m->slug,
            path: $m->path,
            description: $m->description,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator->username ?? null,
            updated_name: $m->updater->username ?? null
        );
    }
}
