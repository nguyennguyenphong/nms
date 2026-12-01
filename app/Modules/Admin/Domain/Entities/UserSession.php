<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class UserSession
{
    private string $id;

    private ?int $user_id;

    private ?string $ip_address;

    private ?string $user_agent;

    private string $payload;

    private int $last_activity;

    private string $device;

    private ?Carbon $expires_at;

    private ?Carbon $revoked_at;

    private ?Carbon $created_at;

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
        $this->user_id = $user_id;
        $this->ip_address = $ip_address;
        $this->user_agent = $user_agent;
        $this->payload = $payload;
        $this->last_activity = $last_activity;
        $this->device = $device;
        $this->expires_at = $expires_at;
        $this->revoked_at = $revoked_at;
        $this->created_at = $created_at;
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
        return $this->user_id;
    }

    public function getIpAddress(): ?string
    {
        return $this->ip_address;
    }

    public function getUserAgent(): ?string
    {
        return $this->user_agent;
    }

    public function getPayload(): string
    {
        return $this->payload;
    }

    public function getLastActivity(): int
    {
        return $this->last_activity;
    }

    public function getLastActivityAt(): Carbon
    {
        return Carbon::createFromTimestamp($this->last_activity);
    }

    public function getDevice(): string
    {
        return $this->device;
    }

    public function getExpiresAt(): ?Carbon
    {
        return $this->expires_at;
    }

    public function getRevokedAt(): ?Carbon
    {
        return $this->revoked_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }
}
