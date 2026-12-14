<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a prayer request.
 */
class PrayerRequest extends BaseEntity
{
    use HasAuditMetadata;

    private ?int $requesterBuddhistId;

    private string $requesterName;

    private ?string $requesterPhone;

    private ?string $requesterEmail;

    private string $requestType;

    private string $content;

    private bool $isPublic;

    private string $status;

    private ?Carbon $scheduledDate;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        ?int $requester_buddhist_id,
        string $requester_name,
        ?string $requester_phone,
        ?string $requester_email,
        string $request_type,
        string $content,
        bool $is_public,
        string $status,
        ?Carbon $scheduled_date,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->requesterBuddhistId = $requester_buddhist_id;
        $this->requesterName = $requester_name;
        $this->requesterPhone = $requester_phone;
        $this->requesterEmail = $requester_email;
        $this->requestType = $request_type;
        $this->content = $content;
        $this->isPublic = $is_public;
        $this->status = $status;
        $this->scheduledDate = $scheduled_date;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    public static function create(
        ?int $requester_buddhist_id,
        ?string $requester_name,
        ?string $requester_phone,
        ?string $requester_email,
        ?string $request_type,
        ?string $content,
        ?bool $is_public,
        ?string $status,
        ?Carbon $scheduled_date,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $requester_buddhist_id,
            (string) ($requester_name ?? ''),
            $requester_phone,
            $requester_email,
            (string) ($request_type ?? ''),
            (string) ($content ?? ''),
            (bool) ($is_public ?? false),
            (string) ($status ?? ''),
            $scheduled_date,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?int $requester_buddhist_id,
        ?string $requester_name,
        ?string $requester_phone,
        ?string $requester_email,
        ?string $request_type,
        ?string $content,
        ?bool $is_public,
        ?string $status,
        ?Carbon $scheduled_date,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $requester_buddhist_id,
            (string) ($requester_name ?? ''),
            $requester_phone,
            $requester_email,
            (string) ($request_type ?? ''),
            (string) ($content ?? ''),
            (bool) ($is_public ?? false),
            (string) ($status ?? ''),
            $scheduled_date,
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        $audit = AuditMetadata::fromArray($attributes);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            requester_buddhist_id: self::parseNullableInt($attributes['requester_buddhist_id'] ?? null),
            requester_name: (string) ($attributes['requester_name'] ?? ''),
            requester_phone: isset($attributes['requester_phone']) ? (string) $attributes['requester_phone'] : null,
            requester_email: isset($attributes['requester_email']) ? (string) $attributes['requester_email'] : null,
            request_type: (string) ($attributes['request_type'] ?? ''),
            content: (string) ($attributes['content'] ?? ''),
            is_public: (bool) ($attributes['is_public'] ?? false),
            status: (string) ($attributes['status'] ?? ''),
            scheduled_date: self::parseNullableCarbon($attributes['scheduled_date'] ?? null),
            deleted_at: $audit->getDeletedAt(),
            created_at: $audit->getCreatedAt(),
            updated_at: $audit->getUpdatedAt(),
            created_by: $audit->getCreatedBy(),
            updated_by: $audit->getUpdatedBy(),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getRequesterBuddhistId(): ?int
    {
        return $this->requesterBuddhistId;
    }

    public function getRequesterName(): string
    {
        return $this->requesterName;
    }

    public function getRequesterPhone(): ?string
    {
        return $this->requesterPhone;
    }

    public function getRequesterEmail(): ?string
    {
        return $this->requesterEmail;
    }

    public function getRequestType(): string
    {
        return $this->requestType;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getIsPublic(): bool
    {
        return $this->isPublic;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getScheduledDate(): ?Carbon
    {
        return $this->scheduledDate;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}
