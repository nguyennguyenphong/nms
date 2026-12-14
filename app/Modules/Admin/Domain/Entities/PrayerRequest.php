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
        ?int $requesterBuddhistId,
        string $requesterName,
        ?string $requesterPhone,
        ?string $requesterEmail,
        string $requestType,
        string $content,
        bool $isPublic,
        string $status,
        ?Carbon $scheduledDate,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->requesterBuddhistId = $requesterBuddhistId;
        $this->requesterName = $requesterName;
        $this->requesterPhone = $requesterPhone;
        $this->requesterEmail = $requesterEmail;
        $this->requestType = $requestType;
        $this->content = $content;
        $this->isPublic = $isPublic;
        $this->status = $status;
        $this->scheduledDate = $scheduledDate;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?int $requesterBuddhistId,
        ?string $requesterName,
        ?string $requesterPhone,
        ?string $requesterEmail,
        ?string $requestType,
        ?string $content,
        ?bool $isPublic,
        ?string $status,
        ?Carbon $scheduledDate,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            $requesterBuddhistId,
            (string) ($requesterName ?? ''),
            $requesterPhone,
            $requesterEmail,
            (string) ($requestType ?? ''),
            (string) ($content ?? ''),
            (bool) ($isPublic ?? false),
            (string) ($status ?? ''),
            $scheduledDate,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $requesterBuddhistId,
        ?string $requesterName,
        ?string $requesterPhone,
        ?string $requesterEmail,
        ?string $requestType,
        ?string $content,
        ?bool $isPublic,
        ?string $status,
        ?Carbon $scheduledDate,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            $requesterBuddhistId,
            (string) ($requesterName ?? ''),
            $requesterPhone,
            $requesterEmail,
            (string) ($requestType ?? ''),
            (string) ($content ?? ''),
            (bool) ($isPublic ?? false),
            (string) ($status ?? ''),
            $scheduledDate,
            null,
            null,
            null,
            null,
            $updatedBy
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
            requesterBuddhistId: self::parseNullableInt($attributes['requester_buddhist_id'] ?? null),
            requesterName: (string) ($attributes['requester_name'] ?? ''),
            requesterPhone: isset($attributes['requester_phone']) ? (string) $attributes['requester_phone'] : null,
            requesterEmail: isset($attributes['requester_email']) ? (string) $attributes['requester_email'] : null,
            requestType: (string) ($attributes['request_type'] ?? ''),
            content: (string) ($attributes['content'] ?? ''),
            isPublic: (bool) ($attributes['is_public'] ?? false),
            status: (string) ($attributes['status'] ?? ''),
            scheduledDate: self::parseNullableCarbon($attributes['scheduled_date'] ?? null),
            deletedAt: $audit->getDeletedAt(),
            createdAt: $audit->getCreatedAt(),
            updatedAt: $audit->getUpdatedAt(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
