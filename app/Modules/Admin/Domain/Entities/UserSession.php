<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;
use Throwable;

/**
 * Domain entity representing an authenticated user session.
 *
 * Uses a string session identifier, so it does not extend BaseEntity (which enforces int $id).
 */
class UserSession
{
    use HasAuditMetadata;

    private string $id;

    private ?int $userId;

    private ?string $ipAddress;

    private ?string $userAgent;

    private string $payload;

    private int $lastActivity;

    private string $device;

    private ?Carbon $expiresAt;

    private ?Carbon $revokedAt;

    public function __construct(
        string $id,
        ?int $user_id,
        ?string $ip_address,
        ?string $user_agent,
        string $payload,
        int $last_activity,
        string $device,
        ?Carbon $expires_at,
        ?Carbon $revoked_at,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->userId = $user_id;
        $this->ipAddress = $ip_address;
        $this->userAgent = $user_agent;
        $this->payload = $payload;
        $this->lastActivity = $last_activity;
        $this->device = $device;
        $this->expiresAt = $expires_at;
        $this->revokedAt = $revoked_at;
        $this->audit = new AuditMetadata(
            createdAt: $created_at,
        );
    }

    public static function create(
        string $id,
        ?int $user_id,
        ?string $ip_address,
        ?string $user_agent,
        string $payload,
        int $last_activity,
        string $device,
        ?Carbon $expires_at,
        ?Carbon $revoked_at
    ): self {
        return new self(
            $id,
            $user_id,
            $ip_address,
            $user_agent,
            $payload,
            $last_activity,
            $device,
            $expires_at,
            $revoked_at,
            null
        );
    }

    public static function update(
        string $id,
        ?int $user_id,
        ?string $ip_address,
        ?string $user_agent,
        string $payload,
        int $last_activity,
        string $device,
        ?Carbon $expires_at,
        ?Carbon $revoked_at
    ): self {
        return new self(
            $id,
            $user_id,
            $ip_address,
            $user_agent,
            $payload,
            $last_activity,
            $device,
            $expires_at,
            $revoked_at,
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
            id: (string) ($attributes['id'] ?? ''),
            user_id: isset($attributes['user_id']) ? (int) $attributes['user_id'] : null,
            ip_address: isset($attributes['ip_address']) ? (string) $attributes['ip_address'] : null,
            user_agent: isset($attributes['user_agent']) ? (string) $attributes['user_agent'] : null,
            payload: (string) ($attributes['payload'] ?? ''),
            last_activity: (int) ($attributes['last_activity'] ?? 0),
            device: (string) ($attributes['device'] ?? ''),
            expires_at: self::parseCarbon($attributes['expires_at'] ?? null),
            revoked_at: self::parseCarbon($attributes['revoked_at'] ?? null),
            created_at: self::parseCarbon($attributes['created_at'] ?? null),
        );
    }

    private static function parseCarbon(mixed $value): ?Carbon
    {
        if ($value instanceof Carbon) {
            return $value;
        }

        $parsed = null;

        if ($value !== null && $value !== '') {
            try {
                $parsed = Carbon::parse((string) $value);
            } catch (Throwable) {
                $parsed = null;
            }
        }

        return $parsed;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getSessionToken(): string
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }

    public function getPayload(): string
    {
        return $this->payload;
    }

    public function getLastActivity(): int
    {
        return $this->lastActivity;
    }

    public function getLastActivityAt(): Carbon
    {
        return Carbon::createFromTimestamp($this->lastActivity);
    }

    public function getDevice(): string
    {
        return $this->device;
    }

    public function getExpiresAt(): ?Carbon
    {
        return $this->expiresAt;
    }

    public function getRevokedAt(): ?Carbon
    {
        return $this->revokedAt;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }
}
