<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNews as TempleNewsModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleNewsRepositoryImpl extends BaseRepository implements TempleNewsRepositoryInterface
{
    protected const CONCURRENCY_MESSAGE = 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.';

    public function __construct(
        protected TempleNewsModel $model,
        private readonly TempleNewsQueryHelper $queryHelper = new TempleNewsQueryHelper,
    ) {}

    /**
     * @return list<TempleNewsEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleNewsModel> $models */
        $models = $this->model->newQuery()
            ->with(['category', 'author', 'creator', 'updater', 'contentSetting'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return $models
            ->map(fn (TempleNewsModel $model): TempleNewsEntity => $this->mapToEntity($model))
            ->values()
            ->all();
    }

    public function create(TempleNewsEntity $entity): TempleNewsEntity
    {
        $audit = $entity->getAudit();
        $model = $this->model->create([
            'category_id' => $entity->getCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'summary' => $entity->getSummary(),
            'content' => $entity->getContent(),
            'video_url' => $entity->getVideoUrl(),
            'author_id' => $entity->getAuthorId() ?? $audit->getCreatedBy(),
            'priority_level' => $entity->getPriorityLevel(),
            'status' => $entity->getStatus(),
            'published_at' => $entity->getPublishedAt(),
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'version' => $entity->getVersion(),
            'created_by' => $audit->getCreatedBy(),
            'updated_by' => $audit->getUpdatedBy(),
        ]);

        $model->loadMissing(['category', 'author', 'creator', 'updater', 'contentSetting']);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleNewsEntity
    {
        /** @var TempleNewsModel|null $model */
        $model = $this->model->query()
            ->with(['category', 'author', 'creator', 'updater', 'contentSetting'])
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('Temple news not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleNewsEntity $entity): TempleNewsEntity
    {
        /** @var TempleNewsModel|null $model */
        $model = $this->model->query()
            ->with(['category', 'author', 'creator', 'updater', 'contentSetting'])
            ->where('id', $entity->getId())
            ->lockForUpdate()
            ->first();

        if ($model === null) {
            throw new NotFoundException('Temple news not found with ID: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);

        $this->assertOptimisticLock($dbVersion, $expectedVersion);

        $model->fill([
            'category_id' => $entity->getCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'summary' => $entity->getSummary(),
            'content' => $entity->getContent(),
            'video_url' => $entity->getVideoUrl(),
            'author_id' => $entity->getAuthorId() ?? $model->author_id,
            'priority_level' => $entity->getPriorityLevel(),
            'status' => $entity->getStatus(),
            'published_at' => $entity->getPublishedAt(),
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'version' => $dbVersion + 1,
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ]);
        $model->save();
        $model->loadMissing(['category', 'author', 'creator', 'updater', 'contentSetting']);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Temple news with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()
            ->with(['category', 'author', 'creator', 'updater', 'contentSetting']);

        $this->queryHelper->applyFilters($query, $filters);
        $this->queryHelper->applySorting($query, $filters);

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleNewsModel $model): TempleNewsEntity => $this->mapToEntity($model));
    }

    public function getTotalNews(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedNews(): int
    {
        return $this->model->query()->onlyTrashed()->count();
    }

    public function getTotalHiddenNews(): int
    {
        return $this->model->query()->where('status', '!=', 'published')->count();
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        $row = $this->model->query()
            ->withTrashed()
            ->selectRaw("
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND status = 'published' THEN 1 END) as active,
                COUNT(CASE WHEN deleted_at IS NULL AND status != 'published' THEN 1 END) as hidden,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted
            ")
            ->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'active' => (int) ($row->active ?? 0),
            'hidden' => (int) ($row->hidden ?? 0),
            'deleted' => (int) ($row->deleted ?? 0),
        ];
    }

    private function mapToEntity(TempleNewsModel $model): TempleNewsEntity
    {
        $contentSetting = null;
        if ($model->relationLoaded('contentSetting') && $model->contentSetting) {
            $contentSetting = $model->contentSetting->toArray();
        }

        return TempleNewsEntity::reconstitute([
            'id' => (int) $model->id,
            'category_id' => (int) $model->category_id,
            'title' => (string) $model->title,
            'slug' => (string) $model->slug,
            'summary' => (string) $model->summary,
            'content' => (string) $model->content,
            'video_url' => $model->video_url,
            'author_id' => $this->parseNullableInt($model->author_id),
            'priority_level' => (int) ($model->priority_level ?? 1),
            'view_count' => (int) ($model->view_count ?? 0),
            'share_count' => (int) ($model->share_count ?? 0),
            'comment_count' => (int) ($model->comment_count ?? 0),
            'like_count' => (int) ($model->like_count ?? 0),
            'status' => (string) ($model->status ?? 'draft'),
            'published_at' => $model->published_at,
            'thumbnail' => $model->thumbnail,
            'banner' => $model->banner,
            'content_setting' => $contentSetting,
            'version' => (int) ($model->version ?? 1),
            'deleted_at' => $model->deleted_at,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
            'created_by' => $this->parseNullableInt($model->created_by),
            'updated_by' => $this->parseNullableInt($model->updated_by),
            'category_name' => $model->category?->news_category_name,
            'author_name' => $model->author?->username,
            'created_name' => $model->creator?->username,
            'updated_name' => $model->updater?->username,
        ]);
    }
}
