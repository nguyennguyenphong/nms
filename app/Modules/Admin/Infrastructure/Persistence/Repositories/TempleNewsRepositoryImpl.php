<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleNews as TempleNewsModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleNewsRepositoryImpl implements TempleNewsRepositoryInterface
{
    private const CONCURRENCY_MESSAGE = 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.';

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

        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(self::CONCURRENCY_MESSAGE);
        }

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

        $perPage = max(1, (int) ($filters['per_page'] ?? 10));
        $page = max(1, (int) ($filters['page'] ?? 1));

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleNewsModel $m): TempleNewsEntity => $this->mapToEntity($m));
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

    private function mapToEntity(TempleNewsModel $m): TempleNewsEntity
    {
        $contentSetting = null;
        if ($m->relationLoaded('contentSetting') && $m->contentSetting) {
            $contentSetting = $m->contentSetting->toArray();
        }

        return new TempleNewsEntity(
            id: (int) $m->id,
            category_id: (int) $m->category_id,
            title: (string) $m->title,
            slug: (string) $m->slug,
            summary: (string) $m->summary,
            content: (string) $m->content,
            video_url: $m->video_url,
            author_id: $m->author_id !== null ? (int) $m->author_id : null,
            priority_level: (int) ($m->priority_level ?? 1),
            view_count: (int) ($m->view_count ?? 0),
            share_count: (int) ($m->share_count ?? 0),
            comment_count: (int) ($m->comment_count ?? 0),
            like_count: (int) ($m->like_count ?? 0),
            status: (string) ($m->status ?? 'draft'),
            published_at: $m->published_at ? Carbon::parse($m->published_at) : null,
            thumbnail: $m->thumbnail,
            banner: $m->banner,
            content_setting: $contentSetting,
            version: (int) ($m->version ?? 1),
            audit: AuditMetadata::fromArray([
                'deleted_at' => $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
                'created_at' => $m->created_at ? Carbon::parse($m->created_at) : null,
                'updated_at' => $m->updated_at ? Carbon::parse($m->updated_at) : null,
                'created_by' => $m->created_by !== null ? (int) $m->created_by : null,
                'updated_by' => $m->updated_by !== null ? (int) $m->updated_by : null,
            ]),
            category_name: $m->category?->news_category_name,
            author_name: $m->author?->username,
            created_name: $m->creator?->username,
            updated_name: $m->updater?->username,
        );
    }
}
