<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleMedia as TempleMediaModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleMediaRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;


class TempleMediaRepositoryImpl implements TempleMediaRepositoryInterface
{
    protected TempleMediaModel $model;

    public function __construct(TempleMediaModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleMediaEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, TempleMediaModel> $models */
        $models = $this->model->query()->orderByDesc('updated_at')->get();

        return $models
            ->map(fn (TempleMediaModel $model): TempleMediaEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(TempleMediaEntity $entity): TempleMediaEntity
    {
        $model = $this->model->create([
            'folder_id' => $entity->getFolderId(),
            'disk' => $entity->getDisk(),
            'path' => $entity->getPath(),
            'url' => $entity->getUrl(),
            'thumbnail_url' => $entity->getThumbnailUrl(),
            'file_name' => $entity->getFileName(),
            'original_name' => $entity->getOriginalName(),
            'mime_type' => $entity->getMimeType(),
            'extension' => $entity->getExtension(),
            'size' => $entity->getSize(),
            'width' => $entity->getWidth(),
            'height' => $entity->getHeight(),
            'duration' => $entity->getDuration(),
            'alt_text' => $entity->getAltText(),
            'title' => $entity->getTitle(),
            'caption' => $entity->getCaption(),
            'conversions' => $entity->getConversions(),
            'is_public' => $entity->getIsPublic(),
            'is_optimized' => $entity->getIsOptimized(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleMediaEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleMedia not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleMediaEntity $entity): TempleMediaEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'folder_id' => $entity->getFolderId(),
            'disk' => $entity->getDisk(),
            'path' => $entity->getPath(),
            'url' => $entity->getUrl(),
            'thumbnail_url' => $entity->getThumbnailUrl(),
            'file_name' => $entity->getFileName(),
            'original_name' => $entity->getOriginalName(),
            'mime_type' => $entity->getMimeType(),
            'extension' => $entity->getExtension(),
            'size' => $entity->getSize(),
            'width' => $entity->getWidth(),
            'height' => $entity->getHeight(),
            'duration' => $entity->getDuration(),
            'alt_text' => $entity->getAltText(),
            'title' => $entity->getTitle(),
            'caption' => $entity->getCaption(),
            'conversions' => $entity->getConversions(),
            'is_public' => $entity->getIsPublic(),
            'is_optimized' => $entity->getIsOptimized(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleMedia with identifier not found');
        }

        return true;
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
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('original_name', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['folder_id'])) {
            $query->where('folder_id', $filters['folder_id']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'id', 'title', 'size', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (TempleMediaModel $m) => $this->mapToEntity($m));
    }

    private function mapToEntity(TempleMediaModel $m): TempleMediaEntity
    {
        return new TempleMediaEntity(
            id: $m->id,
            folder_id: $m->folder_id,
            disk: $m->disk,
            path: $m->path,
            url: $m->url,
            thumbnail_url: $m->thumbnail_url,
            file_name: $m->file_name,
            original_name: $m->original_name,
            mime_type: $m->mime_type,
            extension: $m->extension,
            size: $m->size,
            width: $m->width,
            height: $m->height,
            duration: $m->duration,
            alt_text: $m->alt_text,
            title: $m->title,
            caption: $m->caption,
            conversions: $m->conversions,
            is_public: $m->is_public,
            is_optimized: $m->is_optimized,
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
