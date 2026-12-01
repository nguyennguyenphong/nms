<?php

namespace App\Modules\Admin\Application\Services\TempleEvent;

use App\Models\ContentSetting;
use App\Models\TempleEvent as TempleEventModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TempleEventService
{
    public function __construct(
        protected TempleEventRepositoryInterface $repository
    ) {}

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

            $code = ! empty($dto->code) ? $dto->code : null;
            $slug = ! empty($dto->slug)
                ? Str::slug($dto->slug)
                : generate_unique_slug(new TempleEventModel, $dto->title);

            $entity = TempleEventEntity::create(
                code: $code,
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
                contact_person: $dto->contact_person,
                contact_phone: $dto->contact_phone,
                contact_email: $dto->contact_email,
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
                        'is_public' => isset($settingData['is_public']) ? (int) $settingData['is_public'] : 1,
                        'is_featured' => isset($settingData['is_featured']) ? (int) $settingData['is_featured'] : 0,
                        'is_breaking' => isset($settingData['is_breaking']) ? (int) $settingData['is_breaking'] : 0,
                        'is_repeated' => isset($settingData['is_repeated']) ? (int) $settingData['is_repeated'] : 0,
                        'allow_comment' => isset($settingData['allow_comment']) ? (int) $settingData['allow_comment'] : 1,
                        'allow_share' => isset($settingData['allow_share']) ? (int) $settingData['allow_share'] : 1,
                        'allow_download' => isset($settingData['allow_download']) ? (int) $settingData['allow_download'] : 0,
                        'allow_print' => isset($settingData['allow_print']) ? (int) $settingData['allow_print'] : 0,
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

            return $this->repository->findByCode($created->getCode());
        });
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function findByCode(string $code): TempleEventEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleEventDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existing = $this->repository->findByCode($dto->code);

            if (! $existing) {
                throw new NotFoundException('Temple event not found by code '.$dto->code);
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

            $titleChanged = trim($existing->getTitle()) !== trim($dto->title);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existing->getSlug();

            if ($slugManuallyChanged) {
                $slug = Str::slug($dto->slug);
            } elseif ($titleChanged || empty($dto->slug)) {
                $modelInstance = TempleEventModel::where('code', $dto->code)->first();
                if ($modelInstance) {
                    $slug = generate_unique_slug($modelInstance, $dto->title);
                } else {
                    $slug = Str::slug($dto->title);
                }
            } else {
                $slug = $existing->getSlug();
            }

            if (! $this->hasChanges($existing, $dto, $sortOrder, $slug)) {
                return new UpdateResult($existing, false);
            }

            $thumbnail = $existing->getThumbnail();
            if ($dto->remove_thumbnail) {
                if ($thumbnail) {
                    $cleanPath = ltrim(str_replace('storage/', '', $thumbnail), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $thumbnail = null;
            } elseif ($dto->thumbnail !== null) {
                if ($thumbnail && $thumbnail !== $dto->thumbnail) {
                    $cleanPath = ltrim(str_replace('storage/', '', $thumbnail), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $thumbnail = $dto->thumbnail;
            }

            $banner = $existing->getBanner();
            if ($dto->remove_banner) {
                if ($banner) {
                    $cleanPath = ltrim(str_replace('storage/', '', $banner), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $banner = null;
            } elseif ($dto->banner !== null) {
                if ($banner && $banner !== $dto->banner) {
                    $cleanPath = ltrim(str_replace('storage/', '', $banner), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $banner = $dto->banner;
            }

            $entity = TempleEventEntity::update(
                id: $existing->getId(),
                code: $dto->code,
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
                contact_person: $dto->contact_person,
                contact_phone: $dto->contact_phone,
                contact_email: $dto->contact_email,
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
                        'is_public' => isset($settingData['is_public']) ? (int) $settingData['is_public'] : 0,
                        'is_featured' => isset($settingData['is_featured']) ? (int) $settingData['is_featured'] : 0,
                        'is_breaking' => isset($settingData['is_breaking']) ? (int) $settingData['is_breaking'] : 0,
                        'is_repeated' => isset($settingData['is_repeated']) ? (int) $settingData['is_repeated'] : 0,
                        'allow_comment' => isset($settingData['allow_comment']) ? (int) $settingData['allow_comment'] : 0,
                        'allow_share' => isset($settingData['allow_share']) ? (int) $settingData['allow_share'] : 0,
                        'allow_download' => isset($settingData['allow_download']) ? (int) $settingData['allow_download'] : 0,
                        'allow_print' => isset($settingData['allow_print']) ? (int) $settingData['allow_print'] : 0,
                        'notification_method' => $settingData['notification_method'] ?? 'none',
                        'slug' => $settingSlug,
                        'meta_title' => $settingData['meta_title'] ?? null,
                        'meta_description' => $settingData['meta_description'] ?? null,
                        'meta_keywords' => $settingData['meta_keywords'] ?? null,
                        'updated_by' => $dto->updated_by,
                    ]
                );
            }

            return new UpdateResult($this->repository->findByCode($dto->code), true);
        });
    }

    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            $event = $this->repository->findByCode($code);

            if ($event->getContentSetting()) {
                ContentSetting::where('content_type', TempleEventModel::class)
                    ->where('content_id', $event->getId())
                    ->delete();
            }

            return $this->repository->delete($code);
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
            || (int) ($esc['is_public'] ?? 1) !== (int) ($dsc['is_public'] ?? 1)
            || (int) ($esc['is_featured'] ?? 0) !== (int) ($dsc['is_featured'] ?? 0)
            || (int) ($esc['is_breaking'] ?? 0) !== (int) ($dsc['is_breaking'] ?? 0)
            || (int) ($esc['is_repeated'] ?? 0) !== (int) ($dsc['is_repeated'] ?? 0)
            || (int) ($esc['allow_comment'] ?? 1) !== (int) ($dsc['allow_comment'] ?? 1)
            || (int) ($esc['allow_share'] ?? 1) !== (int) ($dsc['allow_share'] ?? 1)
            || (int) ($esc['allow_download'] ?? 0) !== (int) ($dsc['allow_download'] ?? 0)
            || ($dto->remove_thumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->remove_banner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner)
            || ($esc['meta_title'] ?? '') !== ($dsc['meta_title'] ?? '')
            || ($esc['meta_description'] ?? '') !== ($dsc['meta_description'] ?? '')
            || ($esc['meta_keywords'] ?? '') !== ($dsc['meta_keywords'] ?? '');
    }
}
