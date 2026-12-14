<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleMediaFolder as TempleMediaFolderModel;
use App\Modules\Admin\Application\Contracts\Repositories\MediaFolderRepositoryInterface;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class MediaFolderRepositoryImpl extends BaseRepository implements MediaFolderRepositoryInterface
{
    protected TempleMediaFolderModel $model;

    public function __construct(TempleMediaFolderModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, MediaFolderEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleMediaFolderModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleMediaFolderModel $model): MediaFolderEntity => $this->mapToEntity($model)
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

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $subQuery) use ($search): void {
                $subQuery->where(function (Builder $idQuery) use ($search): void {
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
            'id', 'name', 'slug', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (TempleMediaFolderModel $model): MediaFolderEntity => $this->mapToEntity($model));
    }

    private function mapToEntity(TempleMediaFolderModel $model): MediaFolderEntity
    {
        return new MediaFolderEntity(
            id: $model->id,
            parent_id: $model->parent_id,
            name: $model->name,
            slug: $model->slug,
            path: $model->path,
            description: $model->description,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator->username ?? null,
            updated_name: $model->updater->username ?? null
        );
    }
}
