<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\CharityActivity;

use App\Models\CharityActivity as CharityActivityModel;
use App\Modules\Admin\Application\Contracts\Repositories\CharityActivityRepositoryInterface;
use App\Modules\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Application\Services\Tag\ModelTagSyncService;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Core application service for CharityActivity operations.
 */
class CharityActivityService extends BaseService
{
    public const STATS_CACHE_KEY = 'charity_activity_stats';

    public function __construct(
        private readonly CharityActivityRepositoryInterface $repository,
        private readonly CharityActivityContentSettingHelper $contentSettingHelper,
        private readonly CharityActivityChangeDetector $changeDetector,
        private readonly CharityActivityMediaHelper $mediaHelper,
        private readonly ModelTagSyncService $tagSyncService,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        /** @var array{total: int, active: int, hidden: int, deleted: int} */
        return $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );
    }

    /**
     * @return list<CharityActivityEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(CharityActivityDTO $dto): CharityActivityEntity
    {
        return $this->transaction(function () use ($dto): CharityActivityEntity {
            $entity = CharityActivityEntity::create(
                fundId: $dto->fundId,
                title: $dto->title,
                slug: $dto->slug ?? '',
                description: $dto->description,
                content: $dto->content,
                startDate: $dto->startDate,
                endDate: $dto->endDate,
                targetAmount: $dto->targetAmount,
                status: $dto->status,
                thumbnail: $dto->thumbnail,
                banner: $dto->banner,
                contentSetting: $dto->contentSetting,
                version: 1,
                createdBy: $dto->createdBy,
                updatedBy: $dto->updatedBy,
                type: $dto->type,
                address: $dto->address,
                tags: $dto->tags
            );

            $created = $this->repository->create($entity);

            if (! empty($dto->tags)) {
                $createdModel = CharityActivityModel::query()->find($created->getId());
                if ($createdModel) {
                    $this->tagSyncService->sync($createdModel, $dto->tags, $dto->createdBy);
                }
            }

            if ($dto->contentSetting) {
                $this->contentSettingHelper->sync(
                    dto: $dto,
                    contentId: $created->getId(),
                    slug: ($dto->slug ?: $created->getSlug()).'-settings',
                    isCreate: true,
                );
            }

            $this->mediaHelper->dispatchSync(
                activityId: $created->getId(),
                thumbnail: $created->getThumbnail(),
                banner: $created->getBanner(),
                content: $created->getContent(),
                actorId: $dto->createdBy,
                title: $created->getTitle(),
            );

            return $this->repository->findById($created->getId());
        });
    }

    public function findById(int $id): CharityActivityEntity
    {
        return $this->repository->findById($id);
    }

    public function update(CharityActivityDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->assertCanUpdate($dto);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->changeDetector->hasChanges($existing, $dto, $slug)) {
                return new UpdateResult($existing, false);
            }

            [$thumbnail, $banner] = $this->syncMediaCollections($existing, $dto);
            $updated = $this->persistUpdatedActivity($existing, $dto, $slug, $thumbnail, $banner);
            $this->syncRelatedData($existing, $dto, $slug, $thumbnail, $banner);

            return new UpdateResult($this->repository->findById($updated->getId()), true);
        });
    }

    private function assertCanUpdate(CharityActivityDTO $dto): CharityActivityEntity
    {
        $existing = $this->repository->findById($dto->id);

        if (! $existing) {
            throw new NotFoundException('Charity activity not found with ID: '.$dto->id);
        }

        if ($existing->getVersion() !== $dto->version) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
        }

        return $existing;
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function syncMediaCollections(CharityActivityEntity $existing, CharityActivityDTO $dto): array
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

        if ($dto->removeThumbnail) {
            $this->mediaHelper->detachCollection($existing->getId(), 'thumbnail');
        }

        if ($dto->removeBanner) {
            $this->mediaHelper->detachCollection($existing->getId(), 'banner');
        }

        return [$thumbnail, $banner];
    }

    private function persistUpdatedActivity(
        CharityActivityEntity $existing,
        CharityActivityDTO $dto,
        string $slug,
        ?string $thumbnail,
        ?string $banner
    ): CharityActivityEntity {
        $entity = CharityActivityEntity::update(
            id: $existing->getId(),
            fundId: $dto->fundId,
            title: $dto->title,
            slug: $slug,
            description: $dto->description,
            content: $dto->content,
            startDate: $dto->startDate,
            endDate: $dto->endDate,
            targetAmount: $dto->targetAmount,
            status: $dto->status,
            thumbnail: $thumbnail,
            banner: $banner,
            contentSetting: $dto->contentSetting ?? $existing->getContentSetting(),
            version: $dto->version,
            updatedBy: $dto->updatedBy,
            type: $dto->type,
            address: $dto->address,
            tags: $dto->tags
        );

        return $this->repository->update($entity);
    }

    private function syncRelatedData(
        CharityActivityEntity $existing,
        CharityActivityDTO $dto,
        string $slug,
        ?string $thumbnail,
        ?string $banner
    ): void {
        if ($dto->tags !== null) {
            $updatedModel = CharityActivityModel::query()->find($existing->getId());
            if ($updatedModel) {
                $this->tagSyncService->sync($updatedModel, $dto->tags, $dto->updatedBy);
            }
        }

        if ($dto->contentSetting) {
            $this->contentSettingHelper->sync(
                dto: $dto,
                contentId: $existing->getId(),
                slug: ($slug ?: $existing->getSlug()).'-settings',
                isCreate: false,
            );
        }

        $this->mediaHelper->dispatchSync(
            activityId: $existing->getId(),
            thumbnail: $thumbnail,
            banner: $banner,
            content: $dto->content,
            actorId: $dto->updatedBy,
            title: $dto->title,
        );
    }

    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $activity = $this->repository->findById($id);
            $this->contentSettingHelper->deleteForActivity($activity->getId());

            return $this->repository->delete($id);
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function getTotalActivities(): int
    {
        return $this->repository->getTotalActivities();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    public function updateStatus(int $id, string $status, ?int $userId = null, ?int $version = null): CharityActivityEntity
    {
        return $this->transaction(
            fn (): CharityActivityEntity => $this->repository->quickStatusUpdate($id, $status, $userId, $version)
        );
    }

    private function resolveSlugForUpdate(CharityActivityEntity $existing, CharityActivityDTO $dto): string
    {
        $titleChanged = trim($existing->getTitle()) !== trim($dto->title);
        $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            return Str::slug($dto->slug);
        }

        if ($titleChanged) {
            $modelInstance = CharityActivityModel::where('id', $dto->id)->first();

            return $modelInstance
                ? generateSlug($modelInstance, $dto->title)
                : Str::slug($dto->title);
        }

        return $existing->getSlug();
    }
}
