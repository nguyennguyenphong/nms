<?php

namespace App\Modules\Admin\Application\DTOs\TempleEvent;

/** Data transfer object for TempleEvent operations. */
class TempleEventDTO
{
    public function __construct(
        public readonly int $event_category_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly string $event_type,
        public readonly ?string $location,
        public readonly ?float $map_latitude,
        public readonly ?float $map_longitude,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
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
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly ?array $content_setting = null,
        public readonly ?int $id = null,
        public readonly ?bool $remove_thumbnail = null,
        public readonly ?bool $remove_banner = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create',
        public readonly ?array $tags = null,
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            event_category_id: (int) $data['event_category_id'],
            title: (string) $data['title'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            event_type: $data['event_type'] ?? 'other',
            location: isset($data['location']) ? (string) $data['location'] : null,
            map_latitude: isset($data['map_latitude']) && $data['map_latitude'] !== '' ? (float) $data['map_latitude'] : null,
            map_longitude: isset($data['map_longitude']) && $data['map_longitude'] !== '' ? (float) $data['map_longitude'] : null,
            start_date: isset($data['start_date']) ? (string) $data['start_date'] : null,
            end_date: isset($data['end_date']) ? (string) $data['end_date'] : null,
            requires_approval: isset($data['requires_approval']) ? (bool) $data['requires_approval'] : false,
            requires_registration: isset($data['requires_registration']) ? (bool) $data['requires_registration'] : false,
            max_participants: isset($data['max_participants']) && $data['max_participants'] !== '' ? (int) $data['max_participants'] : null,
            current_participants: isset($data['current_participants']) ? (int) $data['current_participants'] : 0,
            status: $data['status'] ?? 'draft',
            contact_person: isset($data['contact_person']) ? (string) $data['contact_person'] : null,
            contact_phone: isset($data['contact_phone']) ? (string) $data['contact_phone'] : null,
            contact_email: isset($data['contact_email']) ? (string) $data['contact_email'] : null,
            view_count: isset($data['view_count']) ? (int) $data['view_count'] : 0,
            thumbnail: isset($data['thumbnail']) && is_string($data['thumbnail']) ? (string) $data['thumbnail'] : null,
            banner: isset($data['banner']) && is_string($data['banner']) ? (string) $data['banner'] : null,
            created_by: $userId,
            updated_by: $userId,
            content_setting: $data['content_setting'] ?? null,
            id: null,
            operation: 'create',
            tags: isset($data['tags']) && is_array($data['tags']) ? $data['tags'] : null,
        );
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            event_category_id: (int) $data['event_category_id'],
            title: (string) $data['title'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            event_type: $data['event_type'] ?? 'other',
            location: isset($data['location']) ? (string) $data['location'] : null,
            map_latitude: isset($data['map_latitude']) && $data['map_latitude'] !== '' ? (float) $data['map_latitude'] : null,
            map_longitude: isset($data['map_longitude']) && $data['map_longitude'] !== '' ? (float) $data['map_longitude'] : null,
            start_date: isset($data['start_date']) ? (string) $data['start_date'] : null,
            end_date: isset($data['end_date']) ? (string) $data['end_date'] : null,
            requires_approval: isset($data['requires_approval']) ? (bool) $data['requires_approval'] : false,
            requires_registration: isset($data['requires_registration']) ? (bool) $data['requires_registration'] : false,
            max_participants: isset($data['max_participants']) && $data['max_participants'] !== '' ? (int) $data['max_participants'] : null,
            current_participants: isset($data['current_participants']) ? (int) $data['current_participants'] : 0,
            status: $data['status'] ?? 'draft',
            contact_person: isset($data['contact_person']) ? (string) $data['contact_person'] : null,
            contact_phone: isset($data['contact_phone']) ? (string) $data['contact_phone'] : null,
            contact_email: isset($data['contact_email']) ? (string) $data['contact_email'] : null,
            view_count: isset($data['view_count']) ? (int) $data['view_count'] : 0,
            thumbnail: array_key_exists('thumbnail', $data) && is_string($data['thumbnail']) ? $data['thumbnail'] : null,
            banner: array_key_exists('banner', $data) && is_string($data['banner']) ? $data['banner'] : null,
            remove_thumbnail: (bool) ($data['remove_thumbnail'] ?? false),
            remove_banner: (bool) ($data['remove_banner'] ?? false),
            version: isset($data['version']) ? (int) $data['version'] : 1,
            updated_by: $userId,
            content_setting: $data['content_setting'] ?? null,
            operation: 'update',
            tags: array_key_exists('tags', $data) && is_array($data['tags']) ? $data['tags'] : null,
        );
    }

    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'update' => $this->toUpdateArray(),
            default => $this->toCreateArray(),
        };
    }

    private function toCreateArray(): array
    {
        return [
            'id' => $this->id,
            'event_category_id' => $this->event_category_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'event_type' => $this->event_type,
            'location' => $this->location,
            'map_latitude' => $this->map_latitude,
            'map_longitude' => $this->map_longitude,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'requires_approval' => $this->requires_approval,
            'requires_registration' => $this->requires_registration,
            'max_participants' => $this->max_participants,
            'current_participants' => $this->current_participants,
            'status' => $this->status,
            'contact_person' => $this->contact_person,
            'contact_phone' => $this->contact_phone,
            'contact_email' => $this->contact_email,
            'view_count' => $this->view_count,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'content_setting' => $this->content_setting,
        ];
    }

    private function toUpdateArray(): array
    {
        return [
            'id' => $this->id,
            'event_category_id' => $this->event_category_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'event_type' => $this->event_type,
            'location' => $this->location,
            'map_latitude' => $this->map_latitude,
            'map_longitude' => $this->map_longitude,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'requires_approval' => $this->requires_approval,
            'requires_registration' => $this->requires_registration,
            'max_participants' => $this->max_participants,
            'current_participants' => $this->current_participants,
            'status' => $this->status,
            'contact_person' => $this->contact_person,
            'contact_phone' => $this->contact_phone,
            'contact_email' => $this->contact_email,
            'view_count' => $this->view_count,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'remove_thumbnail' => $this->remove_thumbnail,
            'remove_banner' => $this->remove_banner,
            'version' => $this->version,
            'updated_by' => $this->updated_by,
            'content_setting' => $this->content_setting,
        ];
    }
}
