<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class PersonalAccessToken
{
    private ?int $id;

    private ?string $code;

    private ?string $tokenable_type;

    private ?int $tokenable_id;

    private ?string $name;

    private ?string $token_hash;

    private ?array $abilities;

    private ?Carbon $last_used_at;

    private ?Carbon $expires_at;

    private ?Carbon $revoked_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    public function __construct(
        ?int $id,
        ?string $code,
        ?string $tokenable_type,
        ?int $tokenable_id,
        ?string $name,
        ?string $token_hash,
        ?array $abilities,
        ?Carbon $last_used_at,
        ?Carbon $expires_at,
        ?Carbon $revoked_at,
        ?Carbon $created_at,
        ?Carbon $updated_at
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->tokenable_type = $tokenable_type;
        $this->tokenable_id = $tokenable_id;
        $this->name = $name;
        $this->token_hash = $token_hash;
        $this->abilities = $abilities;
        $this->last_used_at = $last_used_at;
        $this->expires_at = $expires_at;
        $this->revoked_at = $revoked_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public static function create(
        ?string $code,
        ?string $tokenable_type,
        ?int $tokenable_id,
        ?string $name,
        ?string $token_hash,
        ?array $abilities,
        ?Carbon $last_used_at,
        ?Carbon $expires_at,
        ?Carbon $revoked_at
    ): self {
        return new self(
            0,
            $code,
            $tokenable_type,
            $tokenable_id,
            $name,
            $token_hash,
            $abilities,
            $last_used_at,
            $expires_at,
            $revoked_at,
            null,
            null
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
        ?string $tokenable_type,
        ?int $tokenable_id,
        ?string $name,
        ?string $token_hash,
        ?array $abilities,
        ?Carbon $last_used_at,
        ?Carbon $expires_at,
        ?Carbon $revoked_at
    ): self {
        return new self(
            $id,
            $code,
            $tokenable_type,
            $tokenable_id,
            $name,
            $token_hash,
            $abilities,
            $last_used_at,
            $expires_at,
            $revoked_at,
            null,
            null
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

    public function getTokenableType(): ?string
    {
        return $this->tokenable_type;
    }

    public function getTokenableId(): ?int
    {
        return $this->tokenable_id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getTokenHash(): ?string
    {
        return $this->token_hash;
    }

    public function getAbilities(): ?array
    {
        return $this->abilities;
    }

    public function getLastUsedAt(): ?Carbon
    {
        return $this->last_used_at;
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

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }
}
