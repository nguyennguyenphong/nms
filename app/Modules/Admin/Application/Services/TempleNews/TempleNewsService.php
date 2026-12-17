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
        return $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );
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
            $sortOrder = $this->contentSettingHelper->resolveSortOrder($dto->contentSetting);
            $slug = ! empty($dto->slug)
                ? generateSlug(new TempleNewsModel, $dto->slug)
                : generateSlug(new TempleNewsModel, $dto->title);

            $publishedAt = $dto->status === 'published' ? now() : null;
            if (! empty($dto->publishedAt)) {
                $publishedAt = Carbon::parse($dto->publishedAt);
            }

            $entity = TempleNewsEntity::create(
                categoryId: $dto->categoryId,
                title: $dto->title,
                summary: $dto->summary,
                content: $dto->content,
                options: [
                    'slug' => $slug,
                    'video_url' => $dto->videoUrl,
                    'author_id' => $dto->authorId,
                    'priority_level' => $dto->priorityLevel,
                    'status' => $dto->status,
                    'published_at' => $publishedAt,
                    'thumbnail' => $dto->thumbnail,
                    'banner' => $dto->banner,
                    'content_setting' => $dto->contentSetting,
                    'created_by' => $dto->createdBy,
                    'updated_by' => $dto->updatedBy,
                    'version' => 1,
                ],
            );

            $created = $this->repository->create($entity);

            if ($dto->contentSetting) {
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
                actorId: $dto->createdBy,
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

            $sortOrder = $this->contentSettingHelper->resolveSortOrder($dto->contentSetting, $existing);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->changeDetector->hasChanges($existing, $dto, $sortOrder, $slug)) {
                return new UpdateResult($existing, false);
            }

            [$thumbnail, $banner] = $this->applyNewsUpdate($existing, $dto, $slug);
            $this->repository->update($existing);
            $this->syncNewsContentSetting($dto, $existing, $slug, $sortOrder);

            $this->mediaHelper->dispatchSync(
                modelId: $existing->getId(),
                thumbnail: $thumbnail,
                banner: $banner,
                content: $dto->content,
                actorId: $dto->updatedBy,
                title: $dto->title,
            );

            return new UpdateResult($this->repository->findById((int) $dto->id), true);
        });
    }

    /**
     * @return array{0: mixed, 1: mixed}
     */
    private function applyNewsUpdate(TempleNewsEntity $existing, TempleNewsDTO $dto, string $slug): array
    {
        $thumbnail = $this->mediaHelper->resolveMediaField(
            $existing->getThumbnail(),
            $dto->thumbnail,
            (bool) $dto->removeThumbnail
        );
        $banner = $this->mediaHelper->resolveMediaField(
            $existing->getBanner(),
            $dto->banner,
            (bool) $dto->removeBanner
        );

        $publishedAt = $existing->getPublishedAt();
        if ($dto->status === 'published' && $publishedAt === null) {
            $publishedAt = now();
        }

        if (! empty($dto->publishedAt)) {
            $publishedAt = Carbon::parse($dto->publishedAt);
        }

        $existing->applyUpdate(
            categoryId: $dto->categoryId,
            title: $dto->title,
            slug: $slug,
            summary: $dto->summary,
            content: $dto->content,
            videoUrl: $dto->videoUrl,
            authorId: $dto->authorId ?? $existing->getAuthorId(),
            priorityLevel: $dto->priorityLevel,
            status: $dto->status,
            publishedAt: $publishedAt,
            thumbnail: $thumbnail,
            banner: $banner,
            contentSetting: $dto->contentSetting,
            updatedBy: $dto->updatedBy,
            version: $dto->version ?? 1,
        );

        return [$thumbnail, $banner];
    }

    private function syncNewsContentSetting(
        TempleNewsDTO $dto,
        TempleNewsEntity $existing,
        string $slug,
        mixed $sortOrder,
    ): void {
        if (! $dto->contentSetting) {
            return;
        }

        $this->contentSettingHelper->sync(
            dto: $dto,
            contentId: $existing->getId(),
            slug: ($slug ?: $existing->getSlug()).'-settings',
            sortOrder: $sortOrder,
            isCreate: false,
        );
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
