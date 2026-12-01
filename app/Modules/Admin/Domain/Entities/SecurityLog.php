<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class SecurityLog
{
    private ?int $id;

    private ?int $user_id;

    private ?string $event_type;

    private ?string $description;

    private ?string $location;

    private ?string $ip_address;

    private ?string $user_agent;

    private ?string $device;

    private ?string $status;

    private ?string $severity;

    private ?Carbon $created_at;

    public function __construct(
        ?int $id,
        ?int $user_id,
        ?string $event_type,
        ?string $description,
        ?string $location,
        ?string $ip_address,
        ?string $user_agent,
        ?string $device,
        ?string $status,
        ?string $severity,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->event_type = $event_type;
        $this->description = $description;
        $this->location = $location;
        $this->ip_address = $ip_address;
        $this->user_agent = $user_agent;
        $this->device = $device;
        $this->status = $status;
        $this->severity = $severity;
        $this->created_at = $created_at;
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
            $event_type,
            $description,
            $location,
            $ip_address,
            $user_agent,
            $device,
            $status,
            $severity,
            null
        );
    }

    public static function update(
        ?int $id,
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
            $event_type,
            $description,
            $location,
            $ip_address,
            $user_agent,
            $device,
            $status,
            $severity,
            null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getEventType(): ?string
    {
        return $this->event_type;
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

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getSeverity(): ?string
    {
        return $this->severity;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }
}
