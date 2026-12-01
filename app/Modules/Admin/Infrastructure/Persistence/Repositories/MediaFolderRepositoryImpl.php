<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\MediaFolderRepositoryInterface;
use App\Models\TempleMediaFolder as TempleMediaFolderModel;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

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
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleMediaFolderModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(MediaFolderEntity $entity): MediaFolderEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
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

    public function findByCode(string $code): MediaFolderEntity
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('MediaFolder not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(MediaFolderEntity $entity): MediaFolderEntity
    {
        $model = $this->model->query()->where('code', $entity->getCode())->firstOrFail();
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

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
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
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'code', 'name', 'slug', 'created_at', 'updated_at',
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
            code: $m->code,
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
