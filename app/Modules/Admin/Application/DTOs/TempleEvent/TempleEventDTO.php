<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleEvent;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/** Data transfer object for TempleEvent operations. */
class TempleEventDTO extends BaseDTO
{
    /**
     * @param  array<string, mixed>|null  $contentSetting
     * @param  array<int, mixed>|null  $tags
     */
    public function __construct(
        public readonly int $eventCategoryId,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly string $eventType,
        public readonly ?string $location,
        public readonly ?float $mapLatitude,
        public readonly ?float $mapLongitude,
        public readonly ?string $startDate,
        public readonly ?string $endDate,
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
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly ?array $contentSetting = null,
        public readonly ?int $id = null,
        public readonly ?bool $removeThumbnail = null,
        public readonly ?bool $removeBanner = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create',
        public readonly ?array $tags = null,
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            eventCategoryId: (int) $data['event_category_id'],
            title: (string) $data['title'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            description: self::nullableString($data['description'] ?? null),
            content: self::nullableString($data['content'] ?? null),
            eventType: (string) ($data['event_type'] ?? 'other'),
            location: self::nullableString($data['location'] ?? null),
            mapLatitude: self::parseNullableFloat($data['map_latitude'] ?? null),
            mapLongitude: self::parseNullableFloat($data['map_longitude'] ?? null),
            startDate: self::nullableString($data['start_date'] ?? null),
            endDate: self::nullableString($data['end_date'] ?? null),
            requiresApproval: self::parseBool($data['requires_approval'] ?? null),
            requiresRegistration: self::parseBool($data['requires_registration'] ?? null),
            maxParticipants: self::parseNullableInt($data['max_participants'] ?? null),
            currentParticipants: self::intOrDefault($data['current_participants'] ?? null, 0),
            status: (string) ($data['status'] ?? 'draft'),
            contactPerson: self::nullableString($data['contact_person'] ?? null),
            contactPhone: self::nullableString($data['contact_phone'] ?? null),
            contactEmail: self::nullableString($data['contact_email'] ?? null),
            viewCount: self::intOrDefault($data['view_count'] ?? null, 0),
            thumbnail: self::nullableString($data['thumbnail'] ?? null),
            banner: self::nullableString($data['banner'] ?? null),
            createdBy: $userId,
            updatedBy: $userId,
            contentSetting: self::nullableArray($data['content_setting'] ?? null),
            id: null,
            operation: 'create',
            tags: self::nullableArray($data['tags'] ?? null),
        );
    }

    private static function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return is_scalar($value) ? (string) $value : null;
    }

    private static function intOrDefault(mixed $value, int $default): int
    {
        return $value !== null ? (int) $value : $default;
    }

    /**
     * @return array<mixed>|null
     */
    private static function nullableArray(mixed $value): ?array
    {
        return is_array($value) ? $value : null;
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            eventCategoryId: (int) $data['event_category_id'],
            title: (string) $data['title'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            description: self::nullableString($data['description'] ?? null),
            content: self::nullableString($data['content'] ?? null),
            eventType: (string) ($data['event_type'] ?? 'other'),
            location: self::nullableString($data['location'] ?? null),
            mapLatitude: self::parseNullableFloat($data['map_latitude'] ?? null),
            mapLongitude: self::parseNullableFloat($data['map_longitude'] ?? null),
            startDate: self::nullableString($data['start_date'] ?? null),
            endDate: self::nullableString($data['end_date'] ?? null),
            requiresApproval: self::parseBool($data['requires_approval'] ?? null),
            requiresRegistration: self::parseBool($data['requires_registration'] ?? null),
            maxParticipants: self::parseNullableInt($data['max_participants'] ?? null),
            currentParticipants: self::intOrDefault($data['current_participants'] ?? null, 0),
            status: (string) ($data['status'] ?? 'draft'),
            contactPerson: self::nullableString($data['contact_person'] ?? null),
            contactPhone: self::nullableString($data['contact_phone'] ?? null),
            contactEmail: self::nullableString($data['contact_email'] ?? null),
            viewCount: self::intOrDefault($data['view_count'] ?? null, 0),
            thumbnail: self::nullableString($data['thumbnail'] ?? null),
            banner: self::nullableString($data['banner'] ?? null),
            removeThumbnail: self::parseBool($data['remove_thumbnail'] ?? null),
            removeBanner: self::parseBool($data['remove_banner'] ?? null),
            version: self::intOrDefault($data['version'] ?? null, 1),
            updatedBy: $userId,
            contentSetting: self::nullableArray($data['content_setting'] ?? null),
            operation: 'update',
            tags: self::nullableArray($data['tags'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'update' => $this->toUpdateArray(),
            default => $this->toCreateArray(),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function toCreateArray(): array
    {
        return [
            'id' => $this->id,
            'event_category_id' => $this->eventCategoryId,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'event_type' => $this->eventType,
            'location' => $this->location,
            'map_latitude' => $this->mapLatitude,
            'map_longitude' => $this->mapLongitude,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'requires_approval' => $this->requiresApproval,
            'requires_registration' => $this->requiresRegistration,
            'max_participants' => $this->maxParticipants,
            'current_participants' => $this->currentParticipants,
            'status' => $this->status,
            'contact_person' => $this->contactPerson,
            'contact_phone' => $this->contactPhone,
            'contact_email' => $this->contactEmail,
            'view_count' => $this->viewCount,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'content_setting' => $this->contentSetting,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function toUpdateArray(): array
    {
        return [
            'id' => $this->id,
            'event_category_id' => $this->eventCategoryId,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'event_type' => $this->eventType,
            'location' => $this->location,
            'map_latitude' => $this->mapLatitude,
            'map_longitude' => $this->mapLongitude,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'requires_approval' => $this->requiresApproval,
            'requires_registration' => $this->requiresRegistration,
            'max_participants' => $this->maxParticipants,
            'current_participants' => $this->currentParticipants,
            'status' => $this->status,
            'contact_person' => $this->contactPerson,
            'contact_phone' => $this->contactPhone,
            'contact_email' => $this->contactEmail,
            'view_count' => $this->viewCount,
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'remove_thumbnail' => $this->removeThumbnail,
            'remove_banner' => $this->removeBanner,
            'version' => $this->version,
            'updated_by' => $this->updatedBy,
            'content_setting' => $this->contentSetting,
        ];
    }
}
