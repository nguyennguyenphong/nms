<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class UserSession
{
    private ?int $id;

    private ?string $session_token;

    private ?int $user_id;

    private ?string $ip_address;

    private ?string $user_agent;

    private ?string $device;

    private ?Carbon $last_activity_at;

    private ?Carbon $expires_at;

    private ?Carbon $revoked_at;

    private ?Carbon $created_at;

    public function __construct(
        ?int $id,
        ?string $session_token,
        ?int $user_id,
        ?string $ip_address,
        ?string $user_agent,
        ?string $device,
        ?Carbon $last_activity_at,
        ?Carbon $expires_at,
        ?Carbon $revoked_at,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->session_token = $session_token;
        $this->user_id = $user_id;
        $this->ip_address = $ip_address;
        $this->user_agent = $user_agent;
        $this->device = $device;
        $this->last_activity_at = $last_activity_at;
        $this->expires_at = $expires_at;
        $this->revoked_at = $revoked_at;
        $this->created_at = $created_at;
    }

    public static function create(
        ?string $session_token,
        ?int $user_id,
        ?string $ip_address,
        ?string $user_agent,
        ?string $device,
        ?Carbon $last_activity_at,
        ?Carbon $expires_at,
        ?Carbon $revoked_at
    ): self {
        return new self(
            0,
            $session_token,
            $user_id,
            $ip_address,
            $user_agent,
            $device,
            $last_activity_at,
            $expires_at,
            $revoked_at,
            null
        );
    }

    public static function update(
        ?int $id,
        ?string $session_token,
        ?int $user_id,
        ?string $ip_address,
        ?string $user_agent,
        ?string $device,
        ?Carbon $last_activity_at,
        ?Carbon $expires_at,
        ?Carbon $revoked_at
    ): self {
        return new self(
            $id,
            $session_token,
            $user_id,
            $ip_address,
            $user_agent,
            $device,
            $last_activity_at,
            $expires_at,
            $revoked_at,
            null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSessionToken(): ?string
    {
        return $this->session_token;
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

    public function getDevice(): ?string
    {
        return $this->device;
    }

    public function getLastActivityAt(): ?Carbon
    {
        return $this->last_activity_at;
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
