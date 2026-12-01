<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class PrayerRequest
{
    private ?int $id;

    private ?string $code;

    private ?int $requester_buddhist_id;

    private ?string $requester_name;

    private ?string $requester_phone;

    private ?string $requester_email;

    private ?string $request_type;

    private ?string $content;

    private ?int $is_public;

    private ?string $status;

    private ?Carbon $scheduled_date;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    public function __construct(
        ?int $id,
        ?string $code,
        ?int $requester_buddhist_id,
        ?string $requester_name,
        ?string $requester_phone,
        ?string $requester_email,
        ?string $request_type,
        ?string $content,
        ?int $is_public,
        ?string $status,
        ?Carbon $scheduled_date,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->requester_buddhist_id = $requester_buddhist_id;
        $this->requester_name = $requester_name;
        $this->requester_phone = $requester_phone;
        $this->requester_email = $requester_email;
        $this->request_type = $request_type;
        $this->content = $content;
        $this->is_public = $is_public;
        $this->status = $status;
        $this->scheduled_date = $scheduled_date;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
    }

    public static function create(
        ?string $code,
        ?int $requester_buddhist_id,
        ?string $requester_name,
        ?string $requester_phone,
        ?string $requester_email,
        ?string $request_type,
        ?string $content,
        ?int $is_public,
        ?string $status,
        ?Carbon $scheduled_date,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $requester_buddhist_id,
            $requester_name,
            $requester_phone,
            $requester_email,
            $request_type,
            $content,
            $is_public,
            $status,
            $scheduled_date,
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
        ?int $requester_buddhist_id,
        ?string $requester_name,
        ?string $requester_phone,
        ?string $requester_email,
        ?string $request_type,
        ?string $content,
        ?int $is_public,
        ?string $status,
        ?Carbon $scheduled_date,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $requester_buddhist_id,
            $requester_name,
            $requester_phone,
            $requester_email,
            $request_type,
            $content,
            $is_public,
            $status,
            $scheduled_date,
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

    public function getRequesterBuddhistId(): ?int
    {
        return $this->requester_buddhist_id;
    }

    public function getRequesterName(): ?string
    {
        return $this->requester_name;
    }

    public function getRequesterPhone(): ?string
    {
        return $this->requester_phone;
    }

    public function getRequesterEmail(): ?string
    {
        return $this->requester_email;
    }

    public function getRequestType(): ?string
    {
        return $this->request_type;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getIsPublic(): ?int
    {
        return $this->is_public;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getScheduledDate(): ?Carbon
    {
        return $this->scheduled_date;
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
}
