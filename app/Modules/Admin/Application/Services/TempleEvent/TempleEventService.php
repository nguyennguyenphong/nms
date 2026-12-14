<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleEvent;

use App\Models\TempleEvent as TempleEventModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Application\Services\Tag\ModelTagSyncService;
use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TempleEventService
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
        return Cache::remember(
            self::STATS_CACHE_KEY,
            now()->addMinutes(10),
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
        return DB::transaction(function () use ($dto): TempleEventEntity {
            $sortOrder = $this->contentSettingHelper->resolveSortOrderForCreate($dto);
            $slug = ! empty($dto->slug)
                ? Str::slug($dto->slug)
                : generateSlug(new TempleEventModel, $dto->title);

            $contact = $this->resolveContactInfo($dto);

            $entity = TempleEventEntity::create(
                eventCategoryId: (int) $dto->event_category_id,
                title: (string) $dto->title,
                description: (string) $dto->description,
                content: (string) $dto->content,
                options: [
                    'slug' => $slug,
                    'event_type' => $dto->event_type,
                    'location' => $dto->location,
                    'map_latitude' => $dto->map_latitude,
                    'map_longitude' => $dto->map_longitude,
                    'start_date' => $dto->start_date ? Carbon::parse($dto->start_date) : null,
                    'end_date' => $dto->end_date ? Carbon::parse($dto->end_date) : null,
                    'requires_approval' => $dto->requires_approval,
                    'requires_registration' => $dto->requires_registration,
                    'max_participants' => $dto->max_participants,
                    'current_participants' => $dto->current_participants,
                    'status' => $dto->status,
                    'contact_person' => $contact['contact_person'],
                    'contact_phone' => $contact['contact_phone'],
                    'contact_email' => $contact['contact_email'],
                    'view_count' => 0,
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
                    isCreate: true
                );
            }

            if ($dto->tags !== null && $dto->tags !== []) {
                $createdModel = TempleEventModel::query()->find($created->getId());
                if ($createdModel) {
                    $this->tagSyncService->sync($createdModel, $dto->tags, $dto->created_by);
                }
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

    public function findById(int $id): TempleEventEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleEventDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById($dto->id);

            if (! $existing) {
                throw new NotFoundException('Temple event not found with ID '.$dto->id);
            }

            if ($existing->getVersion() !== $dto->version) {
                throw new ConcurrencyException(
                    'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
                );
            }

            $contact = $this->resolveContactInfo($dto);
            $sortOrder = $this->contentSettingHelper->resolveSortOrderForUpdate($existing, $dto);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->changeDetector->hasChanges($existing, $dto, $sortOrder, $slug)) {
                return new UpdateResult($existing, false);
            }

            $thumbnail = $this->mediaHelper->resolveMediaField($existing->getThumbnail(), $dto->thumbnail, (bool) $dto->remove_thumbnail);
            $banner = $this->mediaHelper->resolveMediaField($existing->getBanner(), $dto->banner, (bool) $dto->remove_banner);

            $existing->applyUpdate(
                eventCategoryId: (int) $dto->event_category_id,
                title: (string) $dto->title,
                slug: $slug,
                description: (string) $dto->description,
                content: (string) $dto->content,
                eventType: (string) $dto->event_type,
                location: $dto->location,
                mapLatitude: $dto->map_latitude,
                mapLongitude: $dto->map_longitude,
                startDate: $dto->start_date ? Carbon::parse($dto->start_date) : null,
                endDate: $dto->end_date ? Carbon::parse($dto->end_date) : null,
                requiresApproval: (bool) $dto->requires_approval,
                requiresRegistration: (bool) $dto->requires_registration,
                maxParticipants: $dto->max_participants,
                currentParticipants: (int) ($dto->current_participants ?? 0),
                status: (string) $dto->status,
                contactPerson: $contact['contact_person'],
                contactPhone: $contact['contact_phone'],
                contactEmail: $contact['contact_email'],
                viewCount: (int) ($dto->view_count ?? $existing->getViewCount()),
                thumbnail: $thumbnail,
                banner: $banner,
                contentSetting: $dto->content_setting,
                updatedBy: $dto->updated_by,
                version: $dto->version,
            );

            $this->repository->update($existing);

            if ($dto->content_setting) {
                $this->contentSettingHelper->sync(
                    dto: $dto,
                    contentId: $existing->getId(),
                    slug: ($slug ?: $existing->getSlug()).'-settings',
                    sortOrder: $sortOrder,
                    isCreate: false
                );
            }

            if ($dto->tags !== null) {
                $updatedModel = TempleEventModel::query()->find($existing->getId());
                if ($updatedModel) {
                    $this->tagSyncService->sync($updatedModel, $dto->tags, $dto->updated_by);
                }
            }

            $this->mediaHelper->dispatchSync(
                modelId: $existing->getId(),
                thumbnail: $thumbnail,
                banner: $banner,
                content: $dto->content,
                actorId: $dto->updated_by,
                title: $dto->title,
            );

            return new UpdateResult($this->repository->findById($dto->id), true);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id): bool {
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
            'contact_person' => filled($dto->contact_person) ? $dto->contact_person : $getInfo()?->getContactPerson(),
            'contact_phone' => filled($dto->contact_phone) ? $dto->contact_phone : $getInfo()?->getPhone(),
            'contact_email' => filled($dto->contact_email) ? $dto->contact_email : $getInfo()?->getEmail(),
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
