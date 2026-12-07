<?php

namespace App\Modules\Admin\Application\Services\TempleEvent;

use App\Models\ContentSetting;
use App\Models\TempleEvent as TempleEventModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Support\MediaStorage;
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
        protected TempleInfoService $templeInfoService,
    ) {}

    public function getStats(): array
    {
        return Cache::remember(
            self::STATS_CACHE_KEY,
            now()->addMinutes(10),
            fn (): array => $this->repository->getStats()
        );
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleEventDTO $dto): TempleEventEntity
    {
        return DB::transaction(function () use ($dto): TempleEventEntity {
            $sortOrder = $this->resolveSortOrderForCreate($dto);
            $slug = ! empty($dto->slug)
                ? Str::slug($dto->slug)
                : generateSlug(new TempleEventModel, $dto->title);

            $contact = $this->resolveContactInfo($dto);

            $entity = TempleEventEntity::create(
                event_category_id: $dto->event_category_id,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                content: $dto->content,
                event_type: $dto->event_type,
                location: $dto->location,
                map_latitude: $dto->map_latitude,
                map_longitude: $dto->map_longitude,
                start_date: $dto->start_date ? Carbon::parse($dto->start_date) : null,
                end_date: $dto->end_date ? Carbon::parse($dto->end_date) : null,
                requires_approval: $dto->requires_approval,
                requires_registration: $dto->requires_registration,
                max_participants: $dto->max_participants,
                current_participants: $dto->current_participants,
                status: $dto->status,
                contact_person: $contact['contact_person'],
                contact_phone: $contact['contact_phone'],
                contact_email: $contact['contact_email'],
                view_count: 0,
                thumbnail: $dto->thumbnail,
                banner: $dto->banner,
                content_setting: $dto->content_setting,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by,
                version: 1
            );

            $created = $this->repository->create($entity);

            if ($dto->content_setting) {
                $this->syncContentSetting(
                    dto: $dto,
                    contentId: $created->getId(),
                    slug: ($slug ?: Str::slug($dto->title)).'-settings',
                    sortOrder: $sortOrder,
                    isCreate: true
                );
            }

            return $this->repository->findById($created->getId());
        });
    }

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
            $sortOrder = $this->resolveSortOrderForUpdate($existing, $dto);
            $slug = $this->resolveSlugForUpdate($existing, $dto);

            if (! $this->hasChanges($existing, $dto, $sortOrder, $slug)) {
                return new UpdateResult($existing, false);
            }

            $thumbnail = $this->resolveMediaField($existing->getThumbnail(), $dto->thumbnail, (bool) $dto->remove_thumbnail);
            $banner = $this->resolveMediaField($existing->getBanner(), $dto->banner, (bool) $dto->remove_banner);

            $entity = TempleEventEntity::update(
                id: $existing->getId(),
                event_category_id: $dto->event_category_id,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                content: $dto->content,
                event_type: $dto->event_type,
                location: $dto->location,
                map_latitude: $dto->map_latitude,
                map_longitude: $dto->map_longitude,
                start_date: $dto->start_date ? Carbon::parse($dto->start_date) : null,
                end_date: $dto->end_date ? Carbon::parse($dto->end_date) : null,
                requires_approval: $dto->requires_approval,
                requires_registration: $dto->requires_registration,
                max_participants: $dto->max_participants,
                current_participants: $dto->current_participants,
                status: $dto->status,
                contact_person: $contact['contact_person'],
                contact_phone: $contact['contact_phone'],
                contact_email: $contact['contact_email'],
                view_count: $dto->view_count,
                thumbnail: $thumbnail,
                banner: $banner,
                content_setting: $dto->content_setting,
                updated_by: $dto->updated_by,
                version: $dto->version
            );

            $this->repository->update($entity);

            if ($dto->content_setting) {
                $this->syncContentSetting(
                    dto: $dto,
                    contentId: $existing->getId(),
                    slug: ($slug ?: $existing->getSlug()).'-settings',
                    sortOrder: $sortOrder,
                    isCreate: false
                );
            }

            return new UpdateResult($this->repository->findById($dto->id), true);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id): bool {
            $event = $this->repository->findById($id);

            if ($event->getContentSetting()) {
                ContentSetting::where('content_type', TempleEventModel::class)
                    ->where('content_id', $event->getId())
                    ->delete();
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

    private function resolveSortOrderForCreate(TempleEventDTO $dto): int
    {
        if (! empty($dto->content_setting['sort_order']) && (int) $dto->content_setting['sort_order'] > 0) {
            return (int) $dto->content_setting['sort_order'];
        }

        return (int) ContentSetting::where('content_type', TempleEventModel::class)->max('sort_order') + 1;
    }

    private function resolveSortOrderForUpdate(TempleEventEntity $existing, TempleEventDTO $dto): int
    {
        if (! empty($dto->content_setting['sort_order']) && (int) $dto->content_setting['sort_order'] > 0) {
            return (int) $dto->content_setting['sort_order'];
        }

        $currentSetting = $existing->getContentSetting();

        return (int) ($currentSetting['sort_order'] ?? 1);
    }

    private function syncContentSetting(
        TempleEventDTO $dto,
        int $contentId,
        string $slug,
        int $sortOrder,
        bool $isCreate
    ): void {
        $settingData = $dto->content_setting ?? [];

        $payload = [
            'status' => $dto->status === 'published' ? 'published' : 'draft',
            'sort_order' => $sortOrder,
            'is_public' => $settingData['is_public'] ?? $isCreate,
            'is_featured' => $settingData['is_featured'] ?? false,
            'is_breaking' => $settingData['is_breaking'] ?? false,
            'is_repeated' => $settingData['is_repeated'] ?? false,
            'allow_comment' => $settingData['allow_comment'] ?? $isCreate,
            'allow_share' => $settingData['allow_share'] ?? $isCreate,
            'allow_download' => $settingData['allow_download'] ?? false,
            'allow_print' => $settingData['allow_print'] ?? false,
            'notification_method' => $settingData['notification_method'] ?? 'none',
            'slug' => $slug,
            'meta_title' => $settingData['meta_title'] ?? null,
            'meta_description' => $settingData['meta_description'] ?? null,
            'meta_keywords' => $settingData['meta_keywords'] ?? null,
            'updated_by' => $dto->updated_by,
        ];

        if ($isCreate) {
            $payload['created_by'] = $dto->created_by;
        }

        ContentSetting::updateOrCreate(
            [
                'content_type' => TempleEventModel::class,
                'content_id' => $contentId,
            ],
            $payload
        );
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

    private function resolveMediaField(?string $existingPath, ?string $newPath, bool $shouldRemove): ?string
    {
        $resolvedPath = $existingPath;

        if ($shouldRemove) {
            $this->scheduleMediaDeletion($existingPath);
            $resolvedPath = null;
        } elseif ($newPath !== null) {
            if ($existingPath && $existingPath !== $newPath) {
                $this->scheduleMediaDeletion($existingPath);
            }
            $resolvedPath = $newPath;
        }

        return $resolvedPath;
    }

    private function scheduleMediaDeletion(?string $path): void
    {
        if (! $path) {
            return;
        }

        DB::afterCommit(static function () use ($path): void {
            MediaStorage::deletePublicUrl($path);
        });
    }

    private function hasChanges(TempleEventEntity $entity, TempleEventDTO $dto, int $sortOrder, string $slug): bool
    {
        return $this->hasCoreFieldsChanged($entity, $dto, $slug)
            || $this->hasDateOrContactChanged($entity, $dto)
            || $this->hasMediaChanged($entity, $dto)
            || $this->hasContentSettingChanged($entity, $dto, $sortOrder);
    }

    private function hasCoreFieldsChanged(TempleEventEntity $entity, TempleEventDTO $dto, string $slug): bool
    {
        return $entity->getEventCategoryId() !== $dto->event_category_id
            || $entity->getTitle() !== $dto->title
            || $entity->getSlug() !== $slug
            || $entity->getDescription() !== $dto->description
            || $entity->getContent() !== $dto->content
            || $entity->getEventType() !== $dto->event_type
            || $entity->getStatus() !== $dto->status
            || $entity->getLocation() !== $dto->location
            || $entity->getMapLatitude() !== $dto->map_latitude
            || $entity->getMapLongitude() !== $dto->map_longitude
            || $entity->getRequiresApproval() !== $dto->requires_approval
            || $entity->getRequiresRegistration() !== $dto->requires_registration
            || $entity->getMaxParticipants() !== $dto->max_participants;
    }

    private function hasDateOrContactChanged(TempleEventEntity $entity, TempleEventDTO $dto): bool
    {
        return $this->hasDateChanged($entity->getStartDate(), $dto->start_date)
            || $this->hasDateChanged($entity->getEndDate(), $dto->end_date)
            || $entity->getContactPerson() !== $dto->contact_person
            || $entity->getContactPhone() !== $dto->contact_phone
            || $entity->getContactEmail() !== $dto->contact_email;
    }

    private function hasDateChanged(?Carbon $existing, ?string $incoming): bool
    {
        if ($existing === null && empty($incoming)) {
            return false;
        }

        if ($existing === null || empty($incoming)) {
            return true;
        }

        return ! $existing->eq(Carbon::parse($incoming));
    }

    private function hasMediaChanged(TempleEventEntity $entity, TempleEventDTO $dto): bool
    {
        return ($dto->remove_thumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->remove_banner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner);
    }

    private function hasContentSettingChanged(TempleEventEntity $entity, TempleEventDTO $dto, int $sortOrder): bool
    {
        $esc = $entity->getContentSetting() ?? [];
        $dsc = $dto->content_setting ?? [];

        return (int) ($esc['sort_order'] ?? 1) !== $sortOrder
            || ($esc['notification_method'] ?? 'none') !== ($dsc['notification_method'] ?? 'none')
            || (bool) ($esc['is_public'] ?? true) !== (bool) ($dsc['is_public'] ?? true)
            || (bool) ($esc['is_featured'] ?? false) !== (bool) ($dsc['is_featured'] ?? false)
            || (bool) ($esc['is_breaking'] ?? false) !== (bool) ($dsc['is_breaking'] ?? false)
            || (bool) ($esc['is_repeated'] ?? false) !== (bool) ($dsc['is_repeated'] ?? false)
            || (bool) ($esc['allow_comment'] ?? true) !== (bool) ($dsc['allow_comment'] ?? true)
            || (bool) ($esc['allow_share'] ?? true) !== (bool) ($dsc['allow_share'] ?? true)
            || (bool) ($esc['allow_download'] ?? false) !== (bool) ($dsc['allow_download'] ?? false)
            || (bool) ($esc['allow_print'] ?? false) !== (bool) ($dsc['allow_print'] ?? false)
            || ($esc['meta_title'] ?? '') !== ($dsc['meta_title'] ?? '')
            || ($esc['meta_description'] ?? '') !== ($dsc['meta_description'] ?? '')
            || ($esc['meta_keywords'] ?? '') !== ($dsc['meta_keywords'] ?? '');
    }
}
