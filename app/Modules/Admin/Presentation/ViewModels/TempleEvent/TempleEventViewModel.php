<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleEvent;

use Carbon\Carbon;
use JsonSerializable;

class TempleEventViewModel implements JsonSerializable
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?int $event_category_id,
        public readonly ?string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly ?string $event_type,
        public readonly ?string $location,
        public readonly ?int $map_latitude,
        public readonly ?int $map_longitude,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
        public readonly ?int $requires_approval,
        public readonly ?int $requires_registration,
        public readonly ?int $max_participants,
        public readonly ?int $current_participants,
        public readonly ?string $status,
        public readonly ?string $contact_person,
        public readonly ?string $contact_phone,
        public readonly ?string $contact_email,
        public readonly ?int $view_count,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly int $version = 1,
        public readonly ?array $content_setting = null,
        public readonly ?string $deleted_at = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?string $created_name = null,
        public readonly ?string $created_code = null,
        public readonly ?string $updated_name = null,
        public readonly ?string $updated_code = null,
        public readonly ?string $category_name = null,
        public readonly ?string $category_code = null
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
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
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode(),
            category_name: $entity->getCategoryName(),
            category_code: $entity->getCategoryCode()
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'event_category_id' => $this->event_category_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'event_type' => $this->event_type,
            'event_type_label' => match ($this->event_type) {
                'festival' => 'Lễ hội',
                'ceremony' => 'Nghi lễ',
                'teaching' => 'Thuyết pháp',
                'retreat' => 'Khóa tu',
                'pilgrimage' => 'Hành hương',
                'meditation' => 'Thiền định',
                'chanting' => 'Tụng kinh',
                default => 'Khác',
            },
            'location' => $this->location,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'start_date_formatted' => format_datetime($this->start_date),
            'end_date_formatted' => format_datetime($this->end_date),
            'status' => $this->status,
            'status_label' => match ($this->status) {
                'published' => 'Công khai',
                'ongoing' => 'Đang diễn ra',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy',
                default => 'Lưu nháp',
            },
            'status_badge' => match ($this->status) {
                'published' => 'success',
                'ongoing' => 'info',
                'completed' => 'secondary',
                'cancelled' => 'danger',
                default => 'warning',
            },
            'view_count' => $this->view_count ?? 0,
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'category_name' => $this->category_name,
            'category_code' => $this->category_code,
            'detail_url' => $this->code ? route('admin.temple-event.detail', $this->code) : null,
            'category_url' => $this->category_code ? route('admin.temple-event-category.detail', $this->category_code) : null,
            'delete_url' => $this->code ? route('admin.temple-event.delete', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
