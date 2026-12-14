<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a security log entry.
 */
class SecurityLog extends BaseEntity
{
    use HasAuditMetadata;

    private ?int $userId;

    private string $eventType;

    private ?string $description;

    private ?string $location;

    private ?string $ipAddress;

    private ?string $userAgent;

    private string $device;

    private string $status;

    private string $severity;

    public function __construct(
        int $id,
        ?int $userId,
        string $eventType,
        ?string $description,
        ?string $location,
        ?string $ipAddress,
        ?string $userAgent,
        string $device,
        string $status,
        string $severity,
        ?Carbon $createdAt
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->eventType = $eventType;
        $this->description = $description;
        $this->location = $location;
        $this->ipAddress = $ipAddress;
        $this->userAgent = $userAgent;
        $this->device = $device;
        $this->status = $status;
        $this->severity = $severity;
        $this->audit = new AuditMetadata(createdAt: $createdAt);
    }

    public static function create(
        ?int $userId,
        ?string $eventType,
        ?string $description,
        ?string $location,
        ?string $ipAddress,
        ?string $userAgent,
        ?string $device,
        ?string $status,
        ?string $severity
    ): self {
        return new self(
            0,
            $userId,
            (string) ($eventType ?? ''),
            $description,
            $location,
            $ipAddress,
            $userAgent,
            (string) ($device ?? ''),
            (string) ($status ?? ''),
            (string) ($severity ?? ''),
            null
        );
    }

    public static function update(
        int $id,
        ?int $userId,
        ?string $eventType,
        ?string $description,
        ?string $location,
        ?string $ipAddress,
        ?string $userAgent,
        ?string $device,
        ?string $status,
        ?string $severity
    ): self {
        return new self(
            $id,
            $userId,
            (string) ($eventType ?? ''),
            $description,
            $location,
            $ipAddress,
            $userAgent,
            (string) ($device ?? ''),
            (string) ($status ?? ''),
            (string) ($severity ?? ''),
            null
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
            userId: self::parseNullableInt($attributes['user_id'] ?? null),
            eventType: (string) ($attributes['event_type'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            location: self::normalizeNullableString($attributes['location'] ?? null),
            ipAddress: self::normalizeNullableString($attributes['ip_address'] ?? null),
            userAgent: self::normalizeNullableString($attributes['user_agent'] ?? null),
            device: (string) ($attributes['device'] ?? ''),
            status: (string) ($attributes['status'] ?? ''),
            severity: (string) ($attributes['severity'] ?? ''),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
        );
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getEventType(): string
    {
        return $this->eventType;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }

    public function getDevice(): string
    {
        return $this->device;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getSeverity(): string
    {
        return $this->severity;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }
}
