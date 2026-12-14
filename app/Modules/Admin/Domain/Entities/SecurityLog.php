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
        ?int $user_id,
        string $event_type,
        ?string $description,
        ?string $location,
        ?string $ip_address,
        ?string $user_agent,
        string $device,
        string $status,
        string $severity,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->userId = $user_id;
        $this->eventType = $event_type;
        $this->description = $description;
        $this->location = $location;
        $this->ipAddress = $ip_address;
        $this->userAgent = $user_agent;
        $this->device = $device;
        $this->status = $status;
        $this->severity = $severity;
        $this->audit = new AuditMetadata(createdAt: $created_at);
    }

    public static function create(
        ?int $user_id,
        ?string $event_type,
        ?string $description,
        ?string $location,
        ?string $ip_address,
        ?string $user_agent,
        ?string $device,
        ?string $status,
        ?string $severity
    ): self {
        return new self(
            0,
            $user_id,
            (string) ($event_type ?? ''),
            $description,
            $location,
            $ip_address,
            $user_agent,
            (string) ($device ?? ''),
            (string) ($status ?? ''),
            (string) ($severity ?? ''),
            null
        );
    }

    public static function update(
        int $id,
        ?int $user_id,
        ?string $event_type,
        ?string $description,
        ?string $location,
        ?string $ip_address,
        ?string $user_agent,
        ?string $device,
        ?string $status,
        ?string $severity
    ): self {
        return new self(
            $id,
            $user_id,
            (string) ($event_type ?? ''),
            $description,
            $location,
            $ip_address,
            $user_agent,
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
            user_id: self::parseNullableInt($attributes['user_id'] ?? null),
            event_type: (string) ($attributes['event_type'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            location: self::normalizeNullableString($attributes['location'] ?? null),
            ip_address: self::normalizeNullableString($attributes['ip_address'] ?? null),
            user_agent: self::normalizeNullableString($attributes['user_agent'] ?? null),
            device: (string) ($attributes['device'] ?? ''),
            status: (string) ($attributes['status'] ?? ''),
            severity: (string) ($attributes['severity'] ?? ''),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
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
