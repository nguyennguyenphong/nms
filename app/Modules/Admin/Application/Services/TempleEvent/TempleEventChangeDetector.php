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
        return $entity->getEventCategoryId() !== $dto->eventCategoryId
            || $entity->getTitle() !== $dto->title
            || $entity->getSlug() !== $slug
            || $entity->getDescription() !== $dto->description
            || $entity->getContent() !== $dto->content
            || $entity->getEventType() !== $dto->eventType
            || $entity->getStatus() !== $dto->status
            || $entity->getLocation() !== $dto->location
            || $entity->getMapLatitude() !== $dto->mapLatitude
            || $entity->getMapLongitude() !== $dto->mapLongitude
            || $entity->getRequiresApproval() !== $dto->requiresApproval
            || $entity->getRequiresRegistration() !== $dto->requiresRegistration
            || $entity->getMaxParticipants() !== $dto->maxParticipants;
    }

    private function hasDateOrContactChanged(TempleEventEntity $entity, TempleEventDTO $dto): bool
    {
        $startChanged = $dto->startDate
            && (! $entity->getStartDate() || ! $entity->getStartDate()->eq(Carbon::parse($dto->startDate)));
        $endChanged = $dto->endDate
            && (! $entity->getEndDate() || ! $entity->getEndDate()->eq(Carbon::parse($dto->endDate)));

        return $startChanged
            || $endChanged
            || $entity->getContactPerson() !== $dto->contactPerson
            || $entity->getContactPhone() !== $dto->contactPhone
            || $entity->getContactEmail() !== $dto->contactEmail;
    }

    private function hasMediaChanged(TempleEventEntity $entity, TempleEventDTO $dto): bool
    {
        return ($dto->removeThumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->removeBanner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner);
    }
}
