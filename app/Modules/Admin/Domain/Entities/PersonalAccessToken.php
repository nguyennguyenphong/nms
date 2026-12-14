<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a personal access token.
 */
class PersonalAccessToken extends BaseEntity
{
    use HasAuditMetadata;

    private string $tokenableType;

    private int $tokenableId;

    private string $name;

    private string $tokenHash;

    /**
     * @var array<int|string, mixed>|null
     */
    private ?array $abilities;

    private ?Carbon $lastUsedAt;

    private ?Carbon $expiresAt;

    private ?Carbon $revokedAt;

    /**
     * @param  array<int|string, mixed>|null  $abilities
     */
    public function __construct(
        int $id,
        string $tokenable_type,
        int $tokenable_id,
        string $name,
        string $token_hash,
        ?array $abilities,
        ?Carbon $last_used_at,
        ?Carbon $expires_at,
        ?Carbon $revoked_at,
        ?Carbon $created_at,
        ?Carbon $updated_at
    ) {
        $this->id = $id;
        $this->tokenableType = $tokenable_type;
        $this->tokenableId = $tokenable_id;
        $this->name = $name;
        $this->tokenHash = $token_hash;
        $this->abilities = $abilities;
        $this->lastUsedAt = $last_used_at;
        $this->expiresAt = $expires_at;
        $this->revokedAt = $revoked_at;
        $this->audit = new AuditMetadata(
            createdAt: $created_at,
            updatedAt: $updated_at,
        );
    }

    /**
     * @param  array<int|string, mixed>|null  $abilities
     */
    public static function create(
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
            (string) ($tokenable_type ?? ''),
            (int) ($tokenable_id ?? 0),
            (string) ($name ?? ''),
            (string) ($token_hash ?? ''),
            $abilities,
            $last_used_at,
            $expires_at,
            $revoked_at,
            null,
            null
        );
    }

    /**
     * @param  array<int|string, mixed>|null  $abilities
     */
    public static function update(
        int $id,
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
            (string) ($tokenable_type ?? ''),
            (int) ($tokenable_id ?? 0),
            (string) ($name ?? ''),
            (string) ($token_hash ?? ''),
            $abilities,
            $last_used_at,
            $expires_at,
            $revoked_at,
            null,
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
        $audit = AuditMetadata::fromArray($attributes);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            tokenable_type: (string) ($attributes['tokenable_type'] ?? ''),
            tokenable_id: (int) ($attributes['tokenable_id'] ?? 0),
            name: (string) ($attributes['name'] ?? ''),
            token_hash: (string) ($attributes['token_hash'] ?? ''),
            abilities: isset($attributes['abilities']) && is_array($attributes['abilities']) ? $attributes['abilities'] : null,
            last_used_at: self::parseNullableCarbon($attributes['last_used_at'] ?? null),
            expires_at: self::parseNullableCarbon($attributes['expires_at'] ?? null),
            revoked_at: self::parseNullableCarbon($attributes['revoked_at'] ?? null),
            created_at: $audit->getCreatedAt(),
            updated_at: $audit->getUpdatedAt(),
        );
    }

    public function getTokenableType(): string
    {
        return $this->tokenableType;
    }

    public function getTokenableId(): int
    {
        return $this->tokenableId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getTokenHash(): string
    {
        return $this->tokenHash;
    }

    /**
     * @return array<int|string, mixed>|null
     */
    public function getAbilities(): ?array
    {
        return $this->abilities;
    }

    public function getLastUsedAt(): ?Carbon
    {
        return $this->lastUsedAt;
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

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }
}
