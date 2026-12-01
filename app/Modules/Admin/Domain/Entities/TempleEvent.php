<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleEvent
{
    private ?int $id;

    private ?string $code;

    private ?int $event_category_id;

    private ?string $title;

    private ?string $slug;

    private ?string $description;

    private ?string $content;

    private ?string $event_type;

    private ?string $location;

    private ?int $map_latitude;

    private ?int $map_longitude;

    private ?Carbon $start_date;

    private ?Carbon $end_date;

    private ?int $requires_approval;

    private ?int $requires_registration;

    private ?int $max_participants;

    private ?int $current_participants;

    private ?string $status;

    private ?string $contact_person;

    private ?string $contact_phone;

    private ?string $contact_email;

    private ?int $view_count;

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

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    private ?string $category_name;

    private ?string $category_code;

    public function __construct(
        ?int $id,
        ?string $code,
        ?int $event_category_id,
        ?string $title,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?string $event_type,
        ?string $location,
        ?int $map_latitude,
        ?int $map_longitude,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?int $requires_approval,
        ?int $requires_registration,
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
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null,
        ?string $category_name = null,
        ?string $category_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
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
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
        $this->category_name = $category_name;
        $this->category_code = $category_code;
    }

    public static function create(
        ?string $code,
        ?int $event_category_id,
        ?string $title,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?string $event_type,
        ?string $location,
        ?int $map_latitude,
        ?int $map_longitude,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?int $requires_approval,
        ?int $requires_registration,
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
            $code,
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
        ?int $id,
        ?string $code,
        ?int $event_category_id,
        ?string $title,
        ?string $slug,
        ?string $description,
        ?string $content,
        ?string $event_type,
        ?string $location,
        ?int $map_latitude,
        ?int $map_longitude,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?int $requires_approval,
        ?int $requires_registration,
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
            $code,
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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getEventCategoryId(): ?int
    {
        return $this->event_category_id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getEventType(): ?string
    {
        return $this->event_type;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function getMapLatitude(): ?int
    {
        return $this->map_latitude;
    }

    public function getMapLongitude(): ?int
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

    public function getRequiresApproval(): ?int
    {
        return $this->requires_approval;
    }

    public function getRequiresRegistration(): ?int
    {
        return $this->requires_registration;
    }

    public function getMaxParticipants(): ?int
    {
        return $this->max_participants;
    }

    public function getCurrentParticipants(): ?int
    {
        return $this->current_participants;
    }

    public function getStatus(): ?string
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

    public function getViewCount(): ?int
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

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }

    public function getCategoryName(): ?string
    {
        return $this->category_name;
    }

    public function getCategoryCode(): ?string
    {
        return $this->category_code;
    }
}
