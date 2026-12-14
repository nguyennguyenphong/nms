<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Domain entity representing a temple event.
 */
class TempleEvent extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    /**
     * @param  array<string, mixed>|null  $contentSetting
     * @param  list<array{id: int, name: string, slug: string}>  $tags
     */
    private function __construct(
        int $id,
        private int $eventCategoryId,
        private string $title,
        private string $slug,
        private string $description,
        private string $content,
        private string $eventType,
        private ?string $location,
        private ?float $mapLatitude,
        private ?float $mapLongitude,
        private ?Carbon $startDate,
        private ?Carbon $endDate,
        private bool $requiresApproval,
        private bool $requiresRegistration,
        private ?int $maxParticipants,
        private int $currentParticipants,
        private string $status,
        private ?string $contactPerson,
        private ?string $contactPhone,
        private ?string $contactEmail,
        private int $viewCount,
        private ?string $thumbnail,
        private ?string $banner,
        private ?array $contentSetting,
        int $version = 1,
        AuditMetadata $audit = new AuditMetadata,
        private ?string $createdName = null,
        private ?string $updatedName = null,
        private ?string $categoryName = null,
        private array $tags = [],
    ) {
        $this->id = $id;
        $this->version = $version;
        $this->audit = $audit;

        $this->validate();
    }

    /**
     * Create a new domain entity instance before persistence.
     *
     * @param  array<string, mixed>  $options
     */
    public static function create(
        int $eventCategoryId,
        string $title,
        string $description,
        string $content,
        array $options = [],
    ): self {
        return new self(
            id: 0,
            eventCategoryId: $eventCategoryId,
            title: trim($title),
            slug: trim((string) ($options['slug'] ?? '')),
            description: $description,
            content: $content,
            eventType: (string) ($options['event_type'] ?? 'ceremony'),
            location: self::normalizeNullableString($options['location'] ?? null),
            mapLatitude: self::parseNullableFloat($options['map_latitude'] ?? null),
            mapLongitude: self::parseNullableFloat($options['map_longitude'] ?? null),
            startDate: self::parseNullableCarbon($options['start_date'] ?? null),
            endDate: self::parseNullableCarbon($options['end_date'] ?? null),
            requiresApproval: (bool) ($options['requires_approval'] ?? false),
            requiresRegistration: (bool) ($options['requires_registration'] ?? false),
            maxParticipants: self::parseNullableInt($options['max_participants'] ?? null),
            currentParticipants: (int) ($options['current_participants'] ?? 0),
            status: (string) ($options['status'] ?? 'draft'),
            contactPerson: self::normalizeNullableString($options['contact_person'] ?? null),
            contactPhone: self::normalizeNullableString($options['contact_phone'] ?? null),
            contactEmail: self::normalizeNullableString($options['contact_email'] ?? null),
            viewCount: (int) ($options['view_count'] ?? 0),
            thumbnail: self::normalizeNullableString($options['thumbnail'] ?? null),
            banner: self::normalizeNullableString($options['banner'] ?? null),
            contentSetting: is_array($options['content_setting'] ?? null) ? $options['content_setting'] : null,
            version: (int) ($options['version'] ?? 1),
            audit: AuditMetadata::fromArray($options),
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            eventCategoryId: (int) ($attributes['event_category_id'] ?? 0),
            title: (string) ($attributes['title'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            description: (string) ($attributes['description'] ?? ''),
            content: (string) ($attributes['content'] ?? ''),
            eventType: (string) ($attributes['event_type'] ?? 'ceremony'),
            location: self::normalizeNullableString($attributes['location'] ?? null),
            mapLatitude: self::parseNullableFloat($attributes['map_latitude'] ?? null),
            mapLongitude: self::parseNullableFloat($attributes['map_longitude'] ?? null),
            startDate: self::parseNullableCarbon($attributes['start_date'] ?? null),
            endDate: self::parseNullableCarbon($attributes['end_date'] ?? null),
            requiresApproval: (bool) ($attributes['requires_approval'] ?? false),
            requiresRegistration: (bool) ($attributes['requires_registration'] ?? false),
            maxParticipants: self::parseNullableInt($attributes['max_participants'] ?? null),
            currentParticipants: (int) ($attributes['current_participants'] ?? 0),
            status: (string) ($attributes['status'] ?? 'draft'),
            contactPerson: self::normalizeNullableString($attributes['contact_person'] ?? null),
            contactPhone: self::normalizeNullableString($attributes['contact_phone'] ?? null),
            contactEmail: self::normalizeNullableString($attributes['contact_email'] ?? null),
            viewCount: (int) ($attributes['view_count'] ?? 0),
            thumbnail: self::normalizeNullableString($attributes['thumbnail'] ?? null),
            banner: self::normalizeNullableString($attributes['banner'] ?? null),
            contentSetting: is_array($attributes['content_setting'] ?? null) ? $attributes['content_setting'] : null,
            version: (int) ($attributes['version'] ?? 1),
            audit: AuditMetadata::fromArray($attributes),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
            categoryName: isset($attributes['category_name']) ? (string) $attributes['category_name'] : null,
            tags: is_array($attributes['tags'] ?? null) ? $attributes['tags'] : [],
        );
    }

    /**
     * Apply updates to the event while preserving identity and audit info.
     *
     * @param  array<string, mixed>|null  $contentSetting
     */
    public function applyUpdate(
        int $eventCategoryId,
        string $title,
        string $slug,
        string $description,
        string $content,
        string $eventType,
        ?string $location,
        ?float $mapLatitude,
        ?float $mapLongitude,
        ?Carbon $startDate,
        ?Carbon $endDate,
        bool $requiresApproval,
        bool $requiresRegistration,
        ?int $maxParticipants,
        int $currentParticipants,
        string $status,
        ?string $contactPerson,
        ?string $contactPhone,
        ?string $contactEmail,
        int $viewCount,
        ?string $thumbnail,
        ?string $banner,
        ?array $contentSetting,
        ?int $updatedBy = null,
        ?int $version = null,
    ): void {
        $this->eventCategoryId = $eventCategoryId;
        $this->title = trim($title);
        $this->slug = trim($slug);
        $this->description = $description;
        $this->content = $content;
        $this->eventType = $eventType;
        $this->location = self::normalizeNullableString($location);
        $this->mapLatitude = $mapLatitude;
        $this->mapLongitude = $mapLongitude;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->requiresApproval = $requiresApproval;
        $this->requiresRegistration = $requiresRegistration;
        $this->maxParticipants = $maxParticipants;
        $this->currentParticipants = $currentParticipants;
        $this->status = $status;
        $this->contactPerson = self::normalizeNullableString($contactPerson);
        $this->contactPhone = self::normalizeNullableString($contactPhone);
        $this->contactEmail = self::normalizeNullableString($contactEmail);
        $this->viewCount = $viewCount;
        $this->thumbnail = self::normalizeNullableString($thumbnail);
        $this->banner = self::normalizeNullableString($banner);
        $this->contentSetting = $contentSetting;

        $this->refreshAudit($updatedBy);
        $this->applyVersion($version);
        $this->validate();
    }

    private function validate(): void
    {
        if ($this->eventCategoryId <= 0) {
            throw new InvalidArgumentException('Temple event category must be valid.');
        }

        self::assertNotEmpty($this->title, 'Temple event title must not be empty.');
        $this->validateVersion();
    }

    public function getEventCategoryId(): int
    {
        return $this->eventCategoryId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getEventType(): string
    {
        return $this->eventType;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function getMapLatitude(): ?float
    {
        return $this->mapLatitude;
    }

    public function getMapLongitude(): ?float
    {
        return $this->mapLongitude;
    }

    public function getStartDate(): ?Carbon
    {
        return $this->startDate;
    }

    public function getEndDate(): ?Carbon
    {
        return $this->endDate;
    }

    public function getRequiresApproval(): bool
    {
        return $this->requiresApproval;
    }

    public function getRequiresRegistration(): bool
    {
        return $this->requiresRegistration;
    }

    public function getMaxParticipants(): ?int
    {
        return $this->maxParticipants;
    }

    public function getCurrentParticipants(): int
    {
        return $this->currentParticipants;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getContactPerson(): ?string
    {
        return $this->contactPerson;
    }

    public function getContactPhone(): ?string
    {
        return $this->contactPhone;
    }

    public function getContactEmail(): ?string
    {
        return $this->contactEmail;
    }

    public function getViewCount(): int
    {
        return $this->viewCount;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function getBanner(): ?string
    {
        return $this->banner;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getContentSetting(): ?array
    {
        return $this->contentSetting;
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }

    public function getCategoryName(): ?string
    {
        return $this->categoryName;
    }

    /**
     * @return list<array{id: int, name: string, slug: string}>
     */
    public function getTags(): array
    {
        return $this->tags;
    }
}
