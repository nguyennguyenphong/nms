<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleMedia as TempleMediaModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleMediaRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleMedia as TempleMediaEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleMediaRepositoryImpl extends BaseRepository implements TempleMediaRepositoryInterface
{
    public function __construct(
        protected TempleMediaModel $model
    ) {}

    /**
     * @return array<int, TempleMediaEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleMediaModel> $models */
        $models = $this->model->query()->orderByDesc('updated_at')->get();

        return $models
            ->map(fn (TempleMediaModel $model): TempleMediaEntity => $this->mapToEntity($model))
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

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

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
                    ->orWhere('original_name', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['folder_id'])) {
            $query->where('folder_id', $filters['folder_id']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'title', 'size', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (TempleMediaModel $model): TempleMediaEntity => $this->mapToEntity($model));
    }

    private function mapToEntity(TempleMediaModel $model): TempleMediaEntity
    {
        return new TempleMediaEntity(
            id: $model->id,
            folder_id: $model->folder_id,
            disk: $model->disk,
            path: $model->path,
            url: $model->url,
            thumbnail_url: $model->thumbnail_url,
            file_name: $model->file_name,
            original_name: $model->original_name,
            mime_type: $model->mime_type,
            extension: $model->extension,
            size: $model->size,
            width: $model->width,
            height: $model->height,
            duration: $model->duration,
            alt_text: $model->alt_text,
            title: $model->title,
            caption: $model->caption,
            conversions: $model->conversions,
            is_public: $model->is_public,
            is_optimized: $model->is_optimized,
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
