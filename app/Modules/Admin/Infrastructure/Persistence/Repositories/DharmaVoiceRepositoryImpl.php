<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\DharmaVoice as DharmaVoiceModel;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class DharmaVoiceRepositoryImpl implements DharmaVoiceRepositoryInterface
{
    private const RELATIONS = ['category', 'monastic', 'creator', 'updater'];

    public function __construct(
        protected DharmaVoiceModel $model
    ) {}

    public function getAll(): array
    {
        /** @var Collection<int, DharmaVoiceModel> $models */
        $models = $this->model->query()
            ->with(self::RELATIONS)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (DharmaVoiceModel $model): DharmaVoiceEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(DharmaVoiceEntity $entity): DharmaVoiceEntity
    {
        $audit = $entity->getAudit();
        $attributes = [
            'category_id' => $entity->getCategoryId(),
            'monastic_id' => $entity->getMonasticId(),
            'monastic_name' => $entity->getMonasticName(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'type' => $entity->getType(),
            'media_url' => $entity->getMediaUrl(),
            'duration' => $entity->getDuration(),
            'view_count' => $entity->getViewCount(),
            'is_featured' => $entity->getIsFeatured(),
            'status' => $entity->getStatus(),
            'thumbnail' => $entity->getThumbnail(),
            'version' => 1,
            'created_by' => $audit->getCreatedBy(),
            'updated_by' => $audit->getUpdatedBy(),
        ];

        $model = $this->model->create($attributes);
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): DharmaVoiceEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('DharmaVoice not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(DharmaVoiceEntity $entity): DharmaVoiceEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->first();
        if ($model === null) {
            throw new NotFoundException('DharmaVoice with identifier not found: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $model->fill([
            'category_id' => $entity->getCategoryId(),
            'monastic_id' => $entity->getMonasticId(),
            'monastic_name' => $entity->getMonasticName(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'type' => $entity->getType(),
            'media_url' => $entity->getMediaUrl(),
            'duration' => $entity->getDuration(),
            'is_featured' => $entity->getIsFeatured(),
            'status' => $entity->getStatus(),
            'thumbnail' => $entity->getThumbnail(),
            'version' => $dbVersion + 1,
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ]);
        $model->save();
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('DharmaVoice with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', (string) $filters['type']);
        }

        if (! empty($filters['search'])) {
            $this->applySearchFilter($query, trim((string) $filters['search']));
        }

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $allowedSorts = [
            'id',
            'title',
            'slug',
            'type',
            'status',
            'view_count',
            'duration',
            'is_featured',
            'created_at',
            'updated_at',
        ];

        $query->orderBy(
            in_array($sortBy, $allowedSorts, true) ? $sortBy : 'updated_at',
            $sortDir
        );

        $perPage = max(1, (int) ($filters['per_page'] ?? 10));
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (DharmaVoiceModel $m): DharmaVoiceEntity => $this->mapToEntity($m));
    }

    public function getStats(): array
    {
        $row = $this->model->withTrashed()
            ->selectRaw("
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND status = 'published' THEN 1 END) as active,
                COUNT(CASE WHEN deleted_at IS NULL AND status != 'published' THEN 1 END) as hidden,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted
            ")
            ->first();

        return [
            'total' => (int) ($row?->total ?? 0),
            'active' => (int) ($row?->active ?? 0),
            'hidden' => (int) ($row?->hidden ?? 0),
            'deleted' => (int) ($row?->deleted ?? 0),
        ];
    }

    public function getTotalVoices(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('status', '!=', 'published')->count();
    }

    private function applySearchFilter(Builder $query, string $rawSearch): void
    {
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function (Builder $q) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $q->where('id', (int) $rawSearch);
            } else {
                $q->whereRaw('1 = 0');
            }

            $q->orWhere('title', 'like', $search)
                ->orWhere('slug', 'like', $search)
                ->orWhere('description', 'like', $search)
                ->orWhere('monastic_name', 'like', $search)
                ->orWhere('type', 'like', $search)
                ->orWhere('status', 'like', $search);

            $this->applyStatusKeywordSearch($q, $rawSearch);
            $this->applyRelationSearch($q, 'category', 'dharma_category_name', $search);
            $this->applyRelationSearch($q, 'monastic', 'dharma_name', $search, 'full_name');
            $this->applyDateSearch($q, $rawSearch);
        });
    }

    private function applyStatusKeywordSearch(Builder $query, string $rawSearch): void
    {
        $ascii = Str::ascii(Str::lower($rawSearch));

        if (str_contains($ascii, 'phat hanh') || str_contains($ascii, 'published')) {
            $query->orWhere('status', 'published');
        } elseif (str_contains($ascii, 'nhap') || str_contains($ascii, 'draft')) {
            $query->orWhere('status', 'draft');
        } elseif (str_contains($ascii, 'luu tru') || str_contains($ascii, 'archived')) {
            $query->orWhere('status', 'archived');
        }
    }

    private function applyRelationSearch(
        Builder $query,
        string $relation,
        string $column,
        string $search,
        ?string $secondaryColumn = null,
    ): void {
        $query->orWhereHas($relation, function (Builder $relQuery) use ($column, $secondaryColumn, $search): void {
            $relQuery->where($column, 'like', $search);
            if ($secondaryColumn !== null) {
                $relQuery->orWhere($secondaryColumn, 'like', $search);
            }
        });
    }

    private function applyDateSearch(Builder $query, string $rawSearch): void
    {
        $formatted = match (true) {
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $m) => sprintf('%s-%02d-%02d%s', $m[3], (int) $m[2], (int) $m[1], ! empty($m[4]) ? ' '.$m[4] : ''),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $m) => sprintf('-%02d-%02d', (int) $m[2], (int) $m[1]),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $m) => sprintf('%s-%02d', $m[2], (int) $m[1]),
            default => null,
        };

        if ($formatted !== null) {
            $query->orWhere('created_at', 'like', '%'.$formatted.'%')
                ->orWhere('updated_at', 'like', '%'.$formatted.'%');
        }
    }

    private function mapToEntity(DharmaVoiceModel $m): DharmaVoiceEntity
    {
        return DharmaVoiceEntity::reconstitute([
            'id' => $m->id,
            'category_id' => $m->category_id,
            'monastic_id' => $m->monastic_id,
            'monastic_name' => $m->monastic_name,
            'title' => $m->title,
            'slug' => $m->slug,
            'description' => $m->description,
            'content' => $m->content,
            'type' => $m->type,
            'media_url' => $m->media_url,
            'duration' => $m->duration,
            'view_count' => $m->view_count ?? 0,
            'is_featured' => $m->is_featured,
            'status' => $m->status,
            'thumbnail' => $m->thumbnail,
            'version' => $m->version ?? 1,
            'deleted_at' => $m->deleted_at,
            'created_at' => $m->created_at,
            'updated_at' => $m->updated_at,
            'created_by' => $m->created_by,
            'updated_by' => $m->updated_by,
            'category_name' => $m->category?->dharma_category_name,
            'monastic_display_name' => $m->monastic?->dharma_name ?? $m->monastic?->full_name ?? $m->monastic_name,
        ]);
    }
}
