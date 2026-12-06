<?php

namespace App\Modules\Admin\Application\Services\TempleEvent;

use App\Models\ContentSetting;
use App\Models\TempleEvent as TempleEventModel;
use App\Models\TempleInfo;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TempleEventService
{
    public const STATS_CACHE_KEY = 'temple_event_stats';

    public function __construct(
        protected TempleEventRepositoryInterface $repository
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
        return DB::transaction(function () use ($dto) {
            $sortOrder = (! empty($dto->content_setting['sort_order']) && (int) $dto->content_setting['sort_order'] > 0)
                ? (int) $dto->content_setting['sort_order']
                : ((int) ContentSetting::where('content_type', TempleEventModel::class)->max('sort_order') + 1);

            $slug = ! empty($dto->slug)
                ? Str::slug($dto->slug)
                : generate_unique_slug(new TempleEventModel, $dto->title);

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
                $settingData = $dto->content_setting;
                $settingSlug = ($slug ?: Str::slug($dto->title)).'-settings';

                ContentSetting::updateOrCreate(
                    [
                        'content_type' => TempleEventModel::class,
                        'content_id' => $created->getId(),
                    ],
                    [
                        'status' => $dto->status === 'published' ? 'published' : 'draft',
                        'sort_order' => $sortOrder,
                        'is_public' => $settingData['is_public'] ?? true,
                        'is_featured' => $settingData['is_featured'] ?? false,
                        'is_breaking' => $settingData['is_breaking'] ?? false,
                        'is_repeated' => $settingData['is_repeated'] ?? false,
                        'allow_comment' => $settingData['allow_comment'] ?? true,
                        'allow_share' => $settingData['allow_share'] ?? true,
                        'allow_download' => $settingData['allow_download'] ?? false,
                        'allow_print' => $settingData['allow_print'] ?? false,
                        'notification_method' => $settingData['notification_method'] ?? 'none',
                        'slug' => $settingSlug,
                        'meta_title' => $settingData['meta_title'] ?? null,
                        'meta_description' => $settingData['meta_description'] ?? null,
                        'meta_keywords' => $settingData['meta_keywords'] ?? null,
                        'created_by' => $dto->created_by,
                        'updated_by' => $dto->updated_by,
                    ]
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
        return DB::transaction(function () use ($dto) {
            $existing = $this->repository->findById($dto->id);

            if (! $existing) {
                throw new NotFoundException('Temple event not found with ID '.$dto->id);
            }

            if ($existing->getVersion() !== $dto->version) {
                throw new ConcurrencyException(
                    'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
                );
            }

            $currentSetting = $existing->getContentSetting();
            $sortOrder = (! empty($dto->content_setting['sort_order']) && (int) $dto->content_setting['sort_order'] > 0)
                ? (int) $dto->content_setting['sort_order']
                : ($currentSetting['sort_order'] ?? 1);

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

            $updated = $this->repository->update($entity);

            if ($dto->content_setting) {
                $settingData = $dto->content_setting;
                $settingSlug = ($slug ?: $existing->getSlug()).'-settings';

                ContentSetting::updateOrCreate(
                    [
                        'content_type' => TempleEventModel::class,
                        'content_id' => $existing->getId(),
                    ],
                    [
                        'status' => $dto->status === 'published' ? 'published' : 'draft',
                        'sort_order' => $sortOrder,
                        'is_public' => $settingData['is_public'] ?? false,
                        'is_featured' => $settingData['is_featured'] ?? false,
                        'is_breaking' => $settingData['is_breaking'] ?? false,
                        'is_repeated' => $settingData['is_repeated'] ?? false,
                        'allow_comment' => $settingData['allow_comment'] ?? false,
                        'allow_share' => $settingData['allow_share'] ?? false,
                        'allow_download' => $settingData['allow_download'] ?? false,
                        'allow_print' => $settingData['allow_print'] ?? false,
                        'notification_method' => $settingData['notification_method'] ?? 'none',
                        'slug' => $settingSlug,
                        'meta_title' => $settingData['meta_title'] ?? null,
                        'meta_description' => $settingData['meta_description'] ?? null,
                        'meta_keywords' => $settingData['meta_keywords'] ?? null,
                        'updated_by' => $dto->updated_by,
                    ]
                );
            }

            return new UpdateResult($this->repository->findById($dto->id), true);
        });
    }

    private function resolveContactInfo(TempleEventDTO $dto): array
    {
        $info = null;
        $getInfo = static function () use (&$info): ?TempleInfo {
            if ($info === null) {
                $info = TempleInfo::query()->first(['contact_person', 'phone', 'email']);
            }

            return $info;
        };

        return [
            'contact_person' => filled($dto->contact_person)
                ? $dto->contact_person
                : $getInfo()?->contact_person,
            'contact_phone' => filled($dto->contact_phone)
                ? $dto->contact_phone
                : $getInfo()?->phone,
            'contact_email' => filled($dto->contact_email)
                ? $dto->contact_email
                : $getInfo()?->email,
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
                ? generate_unique_slug($modelInstance, $dto->title)
                : Str::slug($dto->title);
        }

        return $existing->getSlug();
    }

    private function resolveMediaField(?string $existingPath, ?string $newPath, bool $shouldRemove): ?string
    {
        if ($shouldRemove) {
            $this->deletePublicStorageFile($existingPath);

            return null;
        }

        if ($newPath !== null) {
            if ($existingPath && $existingPath !== $newPath) {
                $this->deletePublicStorageFile($existingPath);
            }

            return $newPath;
        }

        return $existingPath;
    }

    private function deletePublicStorageFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        $cleanPath = ltrim(str_replace('storage/', '', $path), '/');
        Storage::disk('public')->delete($cleanPath);
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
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

    private function hasChanges(TempleEventEntity $entity, TempleEventDTO $dto, int $sortOrder, string $slug): bool
    {
        $esc = $entity->getContentSetting() ?? [];
        $dsc = $dto->content_setting ?? [];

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
            || ($dto->start_date && (! $entity->getStartDate() || ! $entity->getStartDate()->eq(Carbon::parse($dto->start_date))))
            || ($dto->end_date && (! $entity->getEndDate() || ! $entity->getEndDate()->eq(Carbon::parse($dto->end_date))))
            || $entity->getRequiresApproval() !== $dto->requires_approval
            || $entity->getRequiresRegistration() !== $dto->requires_registration
            || $entity->getMaxParticipants() !== $dto->max_participants
            || $entity->getContactPerson() !== $dto->contact_person
            || $entity->getContactPhone() !== $dto->contact_phone
            || $entity->getContactEmail() !== $dto->contact_email
            || (int) ($esc['sort_order'] ?? 1) !== $sortOrder
            || ($esc['notification_method'] ?? 'none') !== ($dsc['notification_method'] ?? 'none')
            || (bool) ($esc['is_public'] ?? true) !== (bool) ($dsc['is_public'] ?? true)
            || (bool) ($esc['is_featured'] ?? false) !== (bool) ($dsc['is_featured'] ?? false)
            || (bool) ($esc['is_breaking'] ?? false) !== (bool) ($dsc['is_breaking'] ?? false)
            || (bool) ($esc['is_repeated'] ?? false) !== (bool) ($dsc['is_repeated'] ?? false)
            || (bool) ($esc['allow_comment'] ?? true) !== (bool) ($dsc['allow_comment'] ?? true)
            || (bool) ($esc['allow_share'] ?? true) !== (bool) ($dsc['allow_share'] ?? true)
            || (bool) ($esc['allow_download'] ?? false) !== (bool) ($dsc['allow_download'] ?? false)
            || ($dto->remove_thumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->remove_banner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner)
            || ($esc['meta_title'] ?? '') !== ($dsc['meta_title'] ?? '')
            || ($esc['meta_description'] ?? '') !== ($dsc['meta_description'] ?? '')
            || ($esc['meta_keywords'] ?? '') !== ($dsc['meta_keywords'] ?? '');
    }
}
