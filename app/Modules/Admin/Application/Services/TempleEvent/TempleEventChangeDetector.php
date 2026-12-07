<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleEvent;

use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Application\Services\Tag\ModelTagSyncService;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use Carbon\Carbon;

class TempleEventChangeDetector
{
    public function __construct(
        private readonly TempleEventContentSettingHelper $contentSettingHelper,
        private readonly ModelTagSyncService $tagSyncService,
    ) {}

    public function hasChanges(TempleEventEntity $entity, TempleEventDTO $dto, int $sortOrder, string $slug): bool
    {
        return $this->hasCoreFieldsChanged($entity, $dto, $slug)
            || $this->hasDateOrContactChanged($entity, $dto)
            || $this->hasMediaChanged($entity, $dto)
            || $this->contentSettingHelper->hasChanged($entity, $dto, $sortOrder)
            || $this->tagSyncService->hasChanged($entity->getTags(), $dto->tags);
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
        $startChanged = $dto->start_date
            && (! $entity->getStartDate() || ! $entity->getStartDate()->eq(Carbon::parse($dto->start_date)));
        $endChanged = $dto->end_date
            && (! $entity->getEndDate() || ! $entity->getEndDate()->eq(Carbon::parse($dto->end_date)));

        return $startChanged
            || $endChanged
            || $entity->getContactPerson() !== $dto->contact_person
            || $entity->getContactPhone() !== $dto->contact_phone
            || $entity->getContactEmail() !== $dto->contact_email;
    }

    private function hasMediaChanged(TempleEventEntity $entity, TempleEventDTO $dto): bool
    {
        return ($dto->remove_thumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->remove_banner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner);
    }
}
