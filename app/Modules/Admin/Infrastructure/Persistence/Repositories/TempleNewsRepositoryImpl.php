<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsRepositoryInterface;
use App\Models\TempleNews as TempleNewsModel;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TempleNewsRepositoryImpl implements TempleNewsRepositoryInterface
{
    private const RELATIONS = ['creator', 'updater', 'category', 'author', 'contentSetting'];

    protected TempleNewsModel $model;

    public function __construct(TempleNewsModel $model)
    {
        $this->model = $model;
    }

    /** @return TempleNewsEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->with(self::RELATIONS)
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleNewsModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(TempleNewsEntity $entity): TempleNewsEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode() ?: null,
            'category_id' => $entity->getCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'summary' => $entity->getSummary(),
            'content' => $entity->getContent(),
            'video_url' => $entity->getVideoUrl(),
            'author_id' => $entity->getAuthorId(),
            'priority_level' => $entity->getPriorityLevel(),
            'view_count' => $entity->getViewCount() ?? 0,
            'share_count' => $entity->getShareCount() ?? 0,
            'comment_count' => $entity->getCommentCount() ?? 0,
            'like_count' => $entity->getLikeCount() ?? 0,
            'status' => $entity->getStatus(),
            'published_at' => $entity->getPublishedAt()?->toDateTimeString(),
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'version' => 1,
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findByCode(string $code): TempleNewsEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('code', $code)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNews not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleNewsEntity $entity): TempleNewsEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('code', $entity->getCode())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleNews not found by code: '.$entity->getCode());
        }

        $internalId = $model->id;
        $dbVersion = (int) ($model->version ?? 1);
        $expectedVersion = $entity->getVersion();

        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
        }

        $nextVersion = $dbVersion + 1;

        $model->fill([
            'category_id' => $entity->getCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'summary' => $entity->getSummary(),
            'content' => $entity->getContent(),
            'video_url' => $entity->getVideoUrl(),
            'author_id' => $entity->getAuthorId() ?: $model->author_id,
            'priority_level' => $entity->getPriorityLevel(),
            'status' => $entity->getStatus(),
            'published_at' => $entity->getPublishedAt()?->toDateTimeString(),
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'version' => $nextVersion,
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        $model->load(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleNews with identifier not found: '.$code);
        }

        return true;
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'code', 'title', 'view_count', 'priority_level', 'status', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (TempleNewsModel $m) => $this->mapToEntity($m));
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
        return $this->model->query()->where('status', 'draft')->count();
    }

    private function mapToEntity(TempleNewsModel $m): TempleNewsEntity
    {
        $contentSettingArray = null;
        if ($m->relationLoaded('contentSetting') && $m->contentSetting) {
            $contentSettingArray = $m->contentSetting->toArray();
        }

        return new TempleNewsEntity(
            id: $m->id,
            code: $m->code,
            category_id: $m->category_id,
            title: $m->title,
            slug: $m->slug,
            summary: $m->summary ?? '',
            content: $m->content ?? '',
            video_url: $m->video_url,
            author_id: $m->author_id,
            priority_level: (int) ($m->priority_level ?? 1),
            view_count: (int) ($m->view_count ?? 0),
            share_count: (int) ($m->share_count ?? 0),
            comment_count: (int) ($m->comment_count ?? 0),
            like_count: (int) ($m->like_count ?? 0),
            status: $m->status ?? 'draft',
            published_at: $m->published_at ? Carbon::parse($m->published_at) : null,
            thumbnail: $m->thumbnail,
            banner: $m->banner,
            content_setting: $contentSettingArray,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator->full_name ?? $m->creator->username ?? null,
            created_code: $m->creator->code ?? null,
            updated_name: $m->updater->full_name ?? $m->updater->username ?? null,
            updated_code: $m->updater->code ?? null,
            category_name: $m->category->news_category_name ?? null,
            category_code: $m->category->code ?? null,
            author_name: $m->author->full_name ?? $m->author->username ?? null,
            author_code: $m->author->code ?? null
        );
    }
}
