<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleEvent
{
    private int $id;

    private int $event_category_id;

    private string $title;

    private string $slug;

    private string $description;

    private string $content;

    private string $event_type;

    private ?string $location;

    private ?float $map_latitude;

    private ?float $map_longitude;

    private ?Carbon $start_date;

    private ?Carbon $end_date;

    private bool $requires_approval;

    private bool $requires_registration;

    private ?int $max_participants;

    private int $current_participants;

    private string $status;

    private ?string $contact_person;

    private ?string $contact_phone;

    private ?string $contact_email;

    private int $view_count;

    private ?string $thumbnail;

    private ?string $banner;

    private ?array $content_setting;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    private ?string $category_name;

    /**
     * @var list<array{id: int, name: string, slug: string}>
     */
    private array $tags;

    /**
     * @param  list<array{id: int, name: string, slug: string}>  $tags
     */
    public function __construct(
        int $id,
        int $event_category_id,
        string $title,
        string $slug,
        string $description,
        string $content,
        string $event_type,
        ?string $location,
        ?float $map_latitude,
        ?float $map_longitude,
        ?Carbon $start_date,
        ?Carbon $end_date,
        bool $requires_approval,
        bool $requires_registration,
        ?int $max_participants,
        int $current_participants,
        string $status,
        ?string $contact_person,
        ?string $contact_phone,
        ?string $contact_email,
        int $view_count,
        ?string $thumbnail,
        ?string $banner,
        ?array $content_setting,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $category_name = null,
        array $tags = [],
    ) {
        $this->id = $id;
        $this->event_category_id = $event_category_id;
        $this->title = $title;
        $this->slug = $slug;
        $this->description = $description;
        $this->content = $content;
        $this->event_type = $event_type;
        $this->location = $location;
        $this->map_latitude = $map_latitude;
        $this->map_longitude = $map_longitude;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->requires_approval = $requires_approval;
        $this->requires_registration = $requires_registration;
        $this->max_participants = $max_participants;
        $this->current_participants = $current_participants;
        $this->status = $status;
        $this->contact_person = $contact_person;
        $this->contact_phone = $contact_phone;
        $this->contact_email = $contact_email;
        $this->view_count = $view_count;
        $this->thumbnail = $thumbnail;
        $this->banner = $banner;
        $this->content_setting = $content_setting;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->category_name = $category_name;
        $this->tags = $tags;
    }

    public static function create(
        ?int $event_category_id,
        ?string $title,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?string $event_type,
        ?string $location,
        ?float $map_latitude,
        ?float $map_longitude,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?bool $requires_approval,
        ?bool $requires_registration,
        ?int $max_participants,
        ?int $current_participants,
        ?string $status,
        ?string $contact_person,
        ?string $contact_phone,
        ?string $contact_email,
        ?int $view_count,
        ?string $thumbnail,
        ?string $banner,
        ?array $content_setting,
        ?int $created_by,
        ?int $updated_by,
        int $version = 1
    ): self {
        return new self(
            0,
            $event_category_id,
            $title,
            $slug,
            $description,
            $content,
            $event_type,
            $location,
            $map_latitude,
            $map_longitude,
            $start_date,
            $end_date,
            $requires_approval,
            $requires_registration,
            $max_participants,
            $current_participants,
            $status,
            $contact_person,
            $contact_phone,
            $contact_email,
            $view_count,
            $thumbnail,
            $banner,
            $content_setting,
            $version,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?int $event_category_id,
        ?string $title,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?string $event_type,
        ?string $location,
        ?float $map_latitude,
        ?float $map_longitude,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?bool $requires_approval,
        ?bool $requires_registration,
        ?int $max_participants,
        ?int $current_participants,
        ?string $status,
        ?string $contact_person,
        ?string $contact_phone,
        ?string $contact_email,
        ?int $view_count,
        ?string $thumbnail,
        ?string $banner,
        ?array $content_setting,
        ?int $updated_by,
        int $version = 1
    ): self {
        return new self(
            $id,
            $event_category_id,
            $title,
            $slug,
            $description,
            $content,
            $event_type,
            $location,
            $map_latitude,
            $map_longitude,
            $start_date,
            $end_date,
            $requires_approval,
            $requires_registration,
            $max_participants,
            $current_participants,
            $status,
            $contact_person,
            $contact_phone,
            $contact_email,
            $view_count,
            $thumbnail,
            $banner,
            $content_setting,
            $version,
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEventCategoryId(): int
    {
        return $this->event_category_id;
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
        return $this->event_type;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function getMapLatitude(): ?float
    {
        return $this->map_latitude;
    }

    public function getMapLongitude(): ?float
    {
        return $this->map_longitude;
    }

    public function getStartDate(): ?Carbon
    {
        return $this->start_date;
    }

    public function getEndDate(): ?Carbon
    {
        return $this->end_date;
    }

    public function getRequiresApproval(): bool
    {
        return $this->requires_approval;
    }

    public function getRequiresRegistration(): bool
    {
        return $this->requires_registration;
    }

    public function getMaxParticipants(): ?int
    {
        return $this->max_participants;
    }

    public function getCurrentParticipants(): int
    {
        return $this->current_participants;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getContactPerson(): ?string
    {
        return $this->contact_person;
    }

    public function getContactPhone(): ?string
    {
        return $this->contact_phone;
    }

    public function getContactEmail(): ?string
    {
        return $this->contact_email;
    }

    public function getViewCount(): int
    {
        return $this->view_count;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function getBanner(): ?string
    {
        return $this->banner;
    }

    public function getContentSetting(): ?array
    {
        return $this->content_setting;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getCategoryName(): ?string
    {
        return $this->category_name;
    }

    /**
     * @return list<array{id: int, name: string, slug: string}>
     */
    public function getTags(): array
    {
        return $this->tags;
    }
}
