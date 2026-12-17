<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleEvent;

use App\Models\TempleEvent as TempleEventModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Application\Services\Tag\ModelTagSyncService;
use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TempleEventService extends BaseService
{
    public const STATS_CACHE_KEY = 'temple_event_stats';

    public function __construct(
        protected TempleEventRepositoryInterface $repository,
        protected TempleEventContentSettingHelper $contentSettingHelper,
        protected TempleEventChangeDetector $changeDetector,
        protected TempleEventMediaHelper $mediaHelper,
        protected ModelTagSyncService $tagSyncService,
        protected TempleInfoService $templeInfoService,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        return $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );
    }

    /**
     * @return list<TempleEventEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleEventDTO $dto): TempleEventEntity
    {
        return $this->transaction(function () use ($dto): TempleEventEntity {
            $sortOrder = $this->contentSettingHelper->resolveSortOrderForCreate($dto);
            $slug = ! empty($dto->slug)
                ? Str::slug($dto->slug)
                : generateSlug(new TempleEventModel, $dto->title);

            $entity = TempleEventEntity::create(
                eventCategoryId: (int) $dto->eventCategoryId,
                title: (string) $dto->title,
                description: (string) $dto->description,
                content: (string) $dto->content,
                options: $this->buildCreateOptions($dto, $slug),
            );

            $created = $this->repository->create($entity);
            $this->syncCreatedRelations($dto, $created, $slug, $sortOrder);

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
     * @return array<string, mixed>
     */
    private function buildCreateOptions(TempleEventDTO $dto, string $slug): array
    {
        $contact = $this->resolveContactInfo($dto);

        return [
            'slug' => $slug,
            'event_type' => $dto->eventType,
            'location' => $dto->location,
            'map_latitude' => $dto->mapLatitude,
            'map_longitude' => $dto->mapLongitude,
            'start_date' => $dto->startDate ? Carbon::parse($dto->startDate) : null,
            'end_date' => $dto->endDate ? Carbon::parse($dto->endDate) : null,
            'requires_approval' => $dto->requiresApproval,
            'requires_registration' => $dto->requiresRegistration,
            'max_participants' => $dto->maxParticipants,
            'current_participants' => $dto->currentParticipants,
            'status' => $dto->status,
            'contact_person' => $contact['contact_person'],
            'contact_phone' => $contact['contact_phone'],
            'contact_email' => $contact['contact_email'],
            'view_count' => 0,
            'thumbnail' => $dto->thumbnail,
            'banner' => $dto->banner,
            'content_setting' => $dto->contentSetting,
            'created_by' => $dto->createdBy,
            'updated_by' => $dto->updatedBy,
            'version' => 1,
        ];
    }

    private function syncCreatedRelations(
        TempleEventDTO $dto,
        TempleEventEntity $created,
        string $slug,
        mixed $sortOrder,
    ): void {
        if ($dto->contentSetting) {
            $this->contentSettingHelper->sync(
                dto: $dto,
                contentId: $created->getId(),
                slug: ($slug ?: Str::slug($dto->title)).'-settings',
                sortOrder: $sortOrder,
                isCreate: true
            );
        }

        if ($dto->tags === null || $dto->tags === []) {
            return;
        }

        $createdModel = TempleEventModel::query()->find($created->getId());
        if ($createdModel !== null) {
            $this->tagSyncService->sync($createdModel, $dto->tags, $dto->createdBy);
        }
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function findById(int $id): TempleEventEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleEventDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById($dto->id);

            if (! $existing) {
                throw new NotFoundException('Temple event not found with ID '.$dto->id);
            }

            if ($existing->getVersion() !== $dto->version) {
                throw new ConcurrencyException(
                    'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
                );
            }

            $sortOrder = $this->contentSettingHelper->resolveSortOrderForUpdate($existing, $dto);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->changeDetector->hasChanges($existing, $dto, $sortOrder, $slug)) {
                return new UpdateResult($existing, false);
            }

            [$thumbnail, $banner] = $this->applyEventUpdate($existing, $dto, $slug);
            $this->repository->update($existing);
            $this->syncUpdatedRelations($dto, $existing, $slug, $sortOrder);

            $this->mediaHelper->dispatchSync(
                modelId: $existing->getId(),
                thumbnail: $thumbnail,
                banner: $banner,
                content: $dto->content,
                actorId: $dto->updatedBy,
                title: $dto->title,
            );

            return new UpdateResult($this->repository->findById($dto->id), true);
        });
    }

    /**
     * @return array{0: mixed, 1: mixed}
     */
    private function applyEventUpdate(TempleEventEntity $existing, TempleEventDTO $dto, string $slug): array
    {
        $contact = $this->resolveContactInfo($dto);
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

        $existing->applyUpdate(
            eventCategoryId: (int) $dto->eventCategoryId,
            title: (string) $dto->title,
            slug: $slug,
            description: (string) $dto->description,
            content: (string) $dto->content,
            eventType: (string) $dto->eventType,
            location: $dto->location,
            mapLatitude: $dto->mapLatitude,
            mapLongitude: $dto->mapLongitude,
            startDate: $dto->startDate ? Carbon::parse($dto->startDate) : null,
            endDate: $dto->endDate ? Carbon::parse($dto->endDate) : null,
            requiresApproval: (bool) $dto->requiresApproval,
            requiresRegistration: (bool) $dto->requiresRegistration,
            maxParticipants: $dto->maxParticipants,
            currentParticipants: (int) ($dto->currentParticipants ?? 0),
            status: (string) $dto->status,
            contactPerson: $contact['contact_person'],
            contactPhone: $contact['contact_phone'],
            contactEmail: $contact['contact_email'],
            viewCount: (int) ($dto->viewCount ?? $existing->getViewCount()),
            thumbnail: $thumbnail,
            banner: $banner,
            contentSetting: $dto->contentSetting,
            updatedBy: $dto->updatedBy,
            version: $dto->version,
        );

        return [$thumbnail, $banner];
    }

    private function syncUpdatedRelations(
        TempleEventDTO $dto,
        TempleEventEntity $existing,
        string $slug,
        mixed $sortOrder,
    ): void {
        if ($dto->contentSetting) {
            $this->contentSettingHelper->sync(
                dto: $dto,
                contentId: $existing->getId(),
                slug: ($slug ?: $existing->getSlug()).'-settings',
                sortOrder: $sortOrder,
                isCreate: false
            );
        }

        if ($dto->tags === null) {
            return;
        }

        $updatedModel = TempleEventModel::query()->find($existing->getId());
        if ($updatedModel !== null) {
            $this->tagSyncService->sync($updatedModel, $dto->tags, $dto->updatedBy);
        }
    }

    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $event = $this->repository->findById($id);

            if ($event->getContentSetting()) {
                $this->contentSettingHelper->deleteForEvent($event->getId());
            }

            return $this->repository->delete($id);
        });
    }

    public function getTotalEvents(): int
    {
        return $this->repository->getTotalEvents();
    }

    public function getTotalDeletedEvents(): int
    {
        return $this->repository->getTotalDeletedEvents();
    }

    public function getTotalHiddenEvents(): int
    {
        return $this->repository->getTotalHiddenEvents();
    }

    /**
     * @return array{contact_person: mixed, contact_phone: mixed, contact_email: mixed}
     */
    private function resolveContactInfo(TempleEventDTO $dto): array
    {
        $info = null;
        $getInfo = function () use (&$info): ?TempleInfoEntity {
            if ($info === null) {
                $info = $this->templeInfoService->get();
            }

            return $info;
        };

        return [
            'contact_person' => filled($dto->contactPerson) ? $dto->contactPerson : $getInfo()?->getContactPerson(),
            'contact_phone' => filled($dto->contactPhone) ? $dto->contactPhone : $getInfo()?->getPhone(),
            'contact_email' => filled($dto->contactEmail) ? $dto->contactEmail : $getInfo()?->getEmail(),
        ];
    }

    private function resolveSlugForUpdate(TempleEventEntity $existing, TempleEventDTO $dto): string
    {
        $titleChanged = trim($existing->getTitle()) !== trim($dto->title);
        $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            return Str::slug($dto->slug);
        }

        if ($titleChanged || empty($dto->slug)) {
            $modelInstance = TempleEventModel::where('id', $dto->id)->first();

            return $modelInstance
                ? generateSlug($modelInstance, $dto->title)
                : Str::slug($dto->title);
        }

        return $existing->getSlug();
    }
}
