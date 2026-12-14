<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNews;

use App\Models\TempleNews as TempleNewsModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TempleNewsService extends BaseService
{
    public const STATS_CACHE_KEY = 'temple_news_stats';

    public function __construct(
        protected TempleNewsRepositoryInterface $repository,
        protected TempleNewsContentSettingHelper $contentSettingHelper,
        protected TempleNewsChangeDetector $changeDetector,
        protected TempleNewsMediaHelper $mediaHelper,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        /** @var array{total: int, active: int, hidden: int, deleted: int} $stats */
        $stats = $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );

        return $stats;
    }

    /**
     * @return list<TempleNewsEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleNewsDTO $dto): TempleNewsEntity
    {
        return $this->transaction(function () use ($dto): TempleNewsEntity {
            $sortOrder = $this->contentSettingHelper->resolveSortOrder($dto->content_setting);
            $slug = ! empty($dto->slug)
                ? generateSlug(new TempleNewsModel, $dto->slug)
                : generateSlug(new TempleNewsModel, $dto->title);

            $publishedAt = $dto->published_at
                ? Carbon::parse($dto->published_at)
                : ($dto->status === 'published' ? now() : null);

            $entity = TempleNewsEntity::create(
                categoryId: $dto->category_id,
                title: $dto->title,
                summary: $dto->summary,
                content: $dto->content,
                options: [
                    'slug' => $slug,
                    'video_url' => $dto->video_url,
                    'author_id' => $dto->author_id,
                    'priority_level' => $dto->priority_level,
                    'status' => $dto->status,
                    'published_at' => $publishedAt,
                    'thumbnail' => $dto->thumbnail,
                    'banner' => $dto->banner,
                    'content_setting' => $dto->content_setting,
                    'created_by' => $dto->created_by,
                    'updated_by' => $dto->updated_by,
                    'version' => 1,
                ],
            );

            $created = $this->repository->create($entity);

            if ($dto->content_setting) {
                $this->contentSettingHelper->sync(
                    dto: $dto,
                    contentId: $created->getId(),
                    slug: ($slug ?: Str::slug($dto->title)).'-settings',
                    sortOrder: $sortOrder,
                    isCreate: true,
                );
            }

            $this->mediaHelper->dispatchSync(
                modelId: $created->getId(),
                thumbnail: $created->getThumbnail(),
                banner: $created->getBanner(),
                content: $created->getContent(),
                actorId: $dto->created_by,
                title: $created->getTitle(),
            );

            return $this->repository->findById($created->getId());
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function findById(int $id): TempleNewsEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleNewsDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById((int) $dto->id);

            if (! $existing) {
                throw new NotFoundException('Temple news not found with ID '.$dto->id);
            }

            if ($existing->getVersion() !== $dto->version) {
                throw new ConcurrencyException(
                    'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
                );
            }

            $sortOrder = $this->contentSettingHelper->resolveSortOrder($dto->content_setting, $existing);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->changeDetector->hasChanges($existing, $dto, $sortOrder, $slug)) {
                return new UpdateResult($existing, false);
            }

            $thumbnail = $this->mediaHelper->resolveMediaField(
                $existing->getThumbnail(),
                $dto->thumbnail,
                (bool) $dto->remove_thumbnail
            );
            $banner = $this->mediaHelper->resolveMediaField(
                $existing->getBanner(),
                $dto->banner,
                (bool) $dto->remove_banner
            );

            $publishedAt = $dto->published_at
                ? Carbon::parse($dto->published_at)
                : ($dto->status === 'published' && $existing->getPublishedAt() === null
                    ? now()
                    : $existing->getPublishedAt());

            $existing->applyUpdate(
                categoryId: $dto->category_id,
                title: $dto->title,
                slug: $slug,
                summary: $dto->summary,
                content: $dto->content,
                videoUrl: $dto->video_url,
                authorId: $dto->author_id ?? $existing->getAuthorId(),
                priorityLevel: $dto->priority_level,
                status: $dto->status,
                publishedAt: $publishedAt,
                thumbnail: $thumbnail,
                banner: $banner,
                contentSetting: $dto->content_setting,
                updatedBy: $dto->updated_by,
                version: $dto->version ?? 1,
            );

            $this->repository->update($existing);

            if ($dto->content_setting) {
                $this->contentSettingHelper->sync(
                    dto: $dto,
                    contentId: $existing->getId(),
                    slug: ($slug ?: $existing->getSlug()).'-settings',
                    sortOrder: $sortOrder,
                    isCreate: false,
                );
            }

            $this->mediaHelper->dispatchSync(
                modelId: $existing->getId(),
                thumbnail: $thumbnail,
                banner: $banner,
                content: $dto->content,
                actorId: $dto->updated_by,
                title: $dto->title,
            );

            return new UpdateResult($this->repository->findById((int) $dto->id), true);
        });
    }

    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $news = $this->repository->findById($id);

            if ($news->getContentSetting()) {
                $this->contentSettingHelper->deleteForNews($news->getId());
            }

            return $this->repository->delete($id);
        });
    }

    public function getTotalNews(): int
    {
        return $this->getStats()['total'];
    }

    public function getTotalDeletedNews(): int
    {
        return $this->getStats()['deleted'];
    }

    public function getTotalHiddenNews(): int
    {
        return $this->getStats()['hidden'];
    }

    private function resolveSlugForUpdate(TempleNewsEntity $existing, TempleNewsDTO $dto): string
    {
        $titleChanged = trim($existing->getTitle()) !== trim($dto->title);
        $slugChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existing->getSlug();
        $slug = $existing->getSlug();

        if ($slugChanged) {
            $modelInstance = TempleNewsModel::query()->where('id', $dto->id)->first() ?? new TempleNewsModel;
            $slug = generateSlug($modelInstance, (string) $dto->slug);
        } elseif ($titleChanged || empty($dto->slug)) {
            $modelInstance = TempleNewsModel::query()->where('id', $dto->id)->first();
            $slug = $modelInstance
                ? generateSlug($modelInstance, $dto->title)
                : Str::slug($dto->title);
        }

        return $slug;
    }
}
