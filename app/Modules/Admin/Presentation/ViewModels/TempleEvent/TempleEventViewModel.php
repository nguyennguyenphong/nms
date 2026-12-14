<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleEvent;

use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Modules\Admin\Domain\Enums\EventStatus;
use App\Modules\Admin\Domain\Enums\EventType;
use JsonSerializable;

class TempleEventViewModel implements JsonSerializable
{
    /**
     * @param  array<string, mixed>|null  $contentSetting
     * @param  list<array{id: int, name: string, slug: string}>  $tags
     */
    public function __construct(
        public readonly int $id,
        public readonly int $eventCategoryId,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $description,
        public readonly string $content,
        public readonly string $eventType,
        public readonly ?string $location,
        public readonly ?float $mapLatitude,
        public readonly ?float $mapLongitude,
        public readonly string $startDate,
        public readonly string $endDate,
        public readonly bool $requiresApproval,
        public readonly bool $requiresRegistration,
        public readonly ?int $maxParticipants,
        public readonly int $currentParticipants,
        public readonly string $status,
        public readonly ?string $contactPerson,
        public readonly ?string $contactPhone,
        public readonly ?string $contactEmail,
        public readonly int $viewCount,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly int $version = 1,
        public readonly ?array $contentSetting = null,
        public readonly ?string $deletedAt = null,
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly ?string $createdName = null,
        public readonly ?string $updatedName = null,
        public readonly ?string $categoryName = null,
        public readonly ?int $categoryId = null,
        public readonly array $tags = [],
    ) {}

    public static function fromEntity(TempleEventEntity $entity): self
    {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            eventCategoryId: $entity->getEventCategoryId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            eventType: $entity->getEventType(),
            location: $entity->getLocation(),
            mapLatitude: $entity->getMapLatitude(),
            mapLongitude: $entity->getMapLongitude(),
            startDate: $entity->getStartDate()?->toDateTimeString() ?? '',
            endDate: $entity->getEndDate()?->toDateTimeString() ?? '',
            requiresApproval: $entity->getRequiresApproval(),
            requiresRegistration: $entity->getRequiresRegistration(),
            maxParticipants: $entity->getMaxParticipants(),
            currentParticipants: $entity->getCurrentParticipants(),
            status: $entity->getStatus(),
            contactPerson: $entity->getContactPerson(),
            contactPhone: $entity->getContactPhone(),
            contactEmail: $entity->getContactEmail(),
            viewCount: $entity->getViewCount(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            createdAt: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            version: $entity->getVersion(),
            contentSetting: $entity->getContentSetting(),
            deletedAt: $audit->getDeletedAt()?->toDateTimeString(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            categoryName: $entity->getCategoryName(),
            categoryId: $entity->getEventCategoryId(),
            tags: $entity->getTags(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $contentSetting = $this->contentSetting ?? [];
        $rawKeywords = $contentSetting['meta_keywords'] ?? null;
        $metaKeywords = match (true) {
            is_array($rawKeywords) => array_values(array_filter(array_map('strval', $rawKeywords))),
            is_string($rawKeywords) && trim($rawKeywords) !== '' => array_values(array_filter(array_map('trim', explode(',', $rawKeywords)))),
            default => [],
        };

        return [
            'id' => $this->id,
            'event_category_id' => $this->eventCategoryId,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'event_type' => $this->eventType,
            'event_type_label' => EventType::tryFrom($this->eventType)?->label() ?? EventType::Other->label(),
            'location' => $this->location,
            'map_latitude' => $this->mapLatitude,
            'map_longitude' => $this->mapLongitude,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'start_date_formatted' => formatDatetime($this->startDate),
            'end_date_formatted' => formatDatetime($this->endDate),
            'requires_approval' => $this->requiresApproval,
            'requires_registration' => $this->requiresRegistration,
            'max_participants' => $this->maxParticipants,
            'current_participants' => $this->currentParticipants,
            'status' => $this->status,
            'status_label' => EventStatus::tryFrom($this->status)?->label() ?? EventStatus::DRAFT->label(),
            'status_badge' => EventStatus::tryFrom($this->status)?->badge() ?? EventStatus::DRAFT->badge(),
            'contact_person' => $this->contactPerson,
            'contact_phone' => $this->contactPhone,
            'contact_email' => $this->contactEmail,
            'view_count' => $this->viewCount,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'version' => $this->version,
            'content_setting' => $this->contentSetting,
            'is_public' => (bool) ($contentSetting['is_public'] ?? false),
            'is_featured' => (bool) ($contentSetting['is_featured'] ?? false),
            'is_breaking' => (bool) ($contentSetting['is_breaking'] ?? false),
            'is_repeated' => (bool) ($contentSetting['is_repeated'] ?? false),
            'allow_comment' => (bool) ($contentSetting['allow_comment'] ?? false),
            'allow_share' => (bool) ($contentSetting['allow_share'] ?? false),
            'allow_download' => (bool) ($contentSetting['allow_download'] ?? false),
            'allow_print' => (bool) ($contentSetting['allow_print'] ?? false),
            'meta_title' => $contentSetting['meta_title'] ?? null,
            'meta_slug' => $contentSetting['slug'] ?? $contentSetting['meta_slug'] ?? null,
            'meta_description' => $contentSetting['meta_description'] ?? null,
            'meta_keywords' => $metaKeywords,
            'canonical_url' => $contentSetting['canonical_url'] ?? null,
            'created_name' => $this->createdName ?? '-',
            'updated_name' => $this->updatedName ?? '-',
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_at_formatted' => formatDatetime($this->createdAt),
            'updated_at_formatted' => formatDatetime($this->updatedAt),
            'category_name' => $this->categoryName,
            'category_id' => $this->categoryId,
            'tags' => $this->tags,
            'tag_names' => array_map(static fn (array $tag): string => $tag['name'], $this->tags),
            'detail_url' => $this->id ? route('admin.temple-event.detail', $this->id) : null,
            'category_url' => $this->categoryId ? route('admin.temple-event-category.detail', $this->categoryId) : null,
            'delete_confirmation_url' => $this->id ? route('admin.temple-event.confirmDelete', $this->id) : null,
            'delete_url' => $this->id ? route('admin.temple-event.delete', $this->id) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
