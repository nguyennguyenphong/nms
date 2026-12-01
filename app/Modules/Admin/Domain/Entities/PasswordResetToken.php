<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class PasswordResetToken
{
    private ?int $id;

    private ?string $email;

    private ?string $token;

    private ?Carbon $expires_at;

    private ?Carbon $used_at;

    private ?Carbon $created_at;

    public function __construct(
        ?int $id,
        ?string $email,
        ?string $token,
        ?Carbon $expires_at,
        ?Carbon $used_at,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->token = $token;
        $this->expires_at = $expires_at;
        $this->used_at = $used_at;
        $this->created_at = $created_at;
    }

    public static function create(
        ?string $email,
        ?string $token,
        ?Carbon $expires_at,
        ?Carbon $used_at
    ): self {
        return new self(
            0,
            $email,
            $token,
            $expires_at,
            $used_at,
            null
        );
    }

    public static function update(
        ?int $id,
        ?string $email,
        ?string $token,
        ?Carbon $expires_at,
        ?Carbon $used_at
    ): self {
        return new self(
            $id,
            $email,
            $token,
            $expires_at,
            $used_at,
            null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function getExpiresAt(): ?Carbon
    {
        return $this->expires_at;
    }

    public function getUsedAt(): ?Carbon
    {
        return $this->used_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }
}
