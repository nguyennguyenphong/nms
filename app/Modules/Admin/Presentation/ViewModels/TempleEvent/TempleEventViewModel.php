<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleEvent;

use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Modules\Admin\Domain\Enums\EventStatus;
use App\Modules\Admin\Domain\Enums\EventType;
use JsonSerializable;

class TempleEventViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly int $event_category_id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $description,
        public readonly string $content,
        public readonly string $event_type,
        public readonly string $location,
        public readonly ?float $map_latitude,
        public readonly ?float $map_longitude,
        public readonly string $start_date,
        public readonly string $end_date,
        public readonly bool $requires_approval,
        public readonly bool $requires_registration,
        public readonly ?int $max_participants,
        public readonly int $current_participants,
        public readonly string $status,
        public readonly ?string $contact_person,
        public readonly ?string $contact_phone,
        public readonly ?string $contact_email,
        public readonly int $view_count,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly string $created_at,
        public readonly string $updated_at,
        public readonly int $version = 1,
        public readonly ?array $content_setting = null,
        public readonly ?string $deleted_at = null,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?string $created_name = null,
        public readonly ?string $updated_name = null,
        public readonly ?string $category_name = null,
        public readonly ?string $category_id = null,
        public readonly array $tags = [],
    ) {}

    public static function fromEntity(TempleEventEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            event_category_id: $entity->getEventCategoryId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            event_type: $entity->getEventType(),
            location: $entity->getLocation(),
            map_latitude: $entity->getMapLatitude(),
            map_longitude: $entity->getMapLongitude(),
            start_date: $entity->getStartDate()?->toDateTimeString(),
            end_date: $entity->getEndDate()?->toDateTimeString(),
            requires_approval: $entity->getRequiresApproval(),
            requires_registration: $entity->getRequiresRegistration(),
            max_participants: $entity->getMaxParticipants(),
            current_participants: $entity->getCurrentParticipants(),
            status: $entity->getStatus(),
            contact_person: $entity->getContactPerson(),
            contact_phone: $entity->getContactPhone(),
            contact_email: $entity->getContactEmail(),
            view_count: $entity->getViewCount(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            version: $entity->getVersion(),
            content_setting: $entity->getContentSetting(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            category_name: $entity->getCategoryName(),
            category_id: $entity->getEventCategoryId(),
            tags: $entity->getTags(),
        );
    }

    public function toArray(): array
    {
        $contentSetting = $this->content_setting ?? [];
        $rawKeywords = $contentSetting['meta_keywords'] ?? null;
        $metaKeywords = match (true) {
            is_array($rawKeywords) => array_values(array_filter(array_map('strval', $rawKeywords))),
            is_string($rawKeywords) && trim($rawKeywords) !== '' => array_values(array_filter(array_map('trim', explode(',', $rawKeywords)))),
            default => [],
        };

        return [
            'id' => $this->id,
            'event_category_id' => $this->event_category_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'event_type' => $this->event_type,
            'event_type_label' => EventType::tryFrom($this->event_type)?->label() ?? EventType::Other->label(),
            'location' => $this->location,
            'map_latitude' => $this->map_latitude,
            'map_longitude' => $this->map_longitude,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'start_date_formatted' => formatDatetime($this->start_date),
            'end_date_formatted' => formatDatetime($this->end_date),
            'requires_approval' => $this->requires_approval,
            'requires_registration' => $this->requires_registration,
            'max_participants' => $this->max_participants,
            'current_participants' => $this->current_participants,
            'status' => $this->status,
            'status_label' => EventStatus::tryFrom($this->status)?->label() ?? EventStatus::DRAFT->label(),
            'status_badge' => EventStatus::tryFrom($this->status)?->badge() ?? EventStatus::DRAFT->badge(),
            'contact_person' => $this->contact_person,
            'contact_phone' => $this->contact_phone,
            'contact_email' => $this->contact_email,
            'view_count' => $this->view_count ?? 0,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'version' => $this->version,
            'content_setting' => $this->content_setting,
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
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => formatDatetime($this->created_at),
            'updated_at_formatted' => formatDatetime($this->updated_at),
            'category_name' => $this->category_name,
            'category_id' => $this->category_id,
            'tags' => $this->tags,
            'tag_names' => array_map(static fn (array $tag): string => $tag['name'], $this->tags),
            'detail_url' => $this->id ? route('admin.temple-event.detail', $this->id) : null,
            'category_url' => $this->category_id ? route('admin.temple-event-category.detail', $this->category_id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.temple-event.confirmDelete', $this->id) : null,
            'delete_url' => $this->id ? route('admin.temple-event.delete', $this->id) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
