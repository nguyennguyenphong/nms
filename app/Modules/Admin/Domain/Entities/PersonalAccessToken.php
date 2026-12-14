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
        string $tokenableType,
        int $tokenableId,
        string $name,
        string $tokenHash,
        ?array $abilities,
        ?Carbon $lastUsedAt,
        ?Carbon $expiresAt,
        ?Carbon $revokedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt
    ) {
        $this->id = $id;
        $this->tokenableType = $tokenableType;
        $this->tokenableId = $tokenableId;
        $this->name = $name;
        $this->tokenHash = $tokenHash;
        $this->abilities = $abilities;
        $this->lastUsedAt = $lastUsedAt;
        $this->expiresAt = $expiresAt;
        $this->revokedAt = $revokedAt;
        $this->audit = new AuditMetadata(
            createdAt: $createdAt,
            updatedAt: $updatedAt,
        );
    }

    /**
     * @param  array<int|string, mixed>|null  $abilities
     */
    public static function create(
        ?string $tokenableType,
        ?int $tokenableId,
        ?string $name,
        ?string $tokenHash,
        ?array $abilities,
        ?Carbon $lastUsedAt,
        ?Carbon $expiresAt,
        ?Carbon $revokedAt
    ): self {
        return new self(
            0,
            (string) ($tokenableType ?? ''),
            (int) ($tokenableId ?? 0),
            (string) ($name ?? ''),
            (string) ($tokenHash ?? ''),
            $abilities,
            $lastUsedAt,
            $expiresAt,
            $revokedAt,
            null,
            null
        );
    }

    /**
     * @param  array<int|string, mixed>|null  $abilities
     */
    public static function update(
        int $id,
        ?string $tokenableType,
        ?int $tokenableId,
        ?string $name,
        ?string $tokenHash,
        ?array $abilities,
        ?Carbon $lastUsedAt,
        ?Carbon $expiresAt,
        ?Carbon $revokedAt
    ): self {
        return new self(
            $id,
            (string) ($tokenableType ?? ''),
            (int) ($tokenableId ?? 0),
            (string) ($name ?? ''),
            (string) ($tokenHash ?? ''),
            $abilities,
            $lastUsedAt,
            $expiresAt,
            $revokedAt,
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
            tokenableType: (string) ($attributes['tokenable_type'] ?? ''),
            tokenableId: (int) ($attributes['tokenable_id'] ?? 0),
            name: (string) ($attributes['name'] ?? ''),
            tokenHash: (string) ($attributes['token_hash'] ?? ''),
            abilities: isset($attributes['abilities']) && is_array($attributes['abilities']) ? $attributes['abilities'] : null,
            lastUsedAt: self::parseNullableCarbon($attributes['last_used_at'] ?? null),
            expiresAt: self::parseNullableCarbon($attributes['expires_at'] ?? null),
            revokedAt: self::parseNullableCarbon($attributes['revoked_at'] ?? null),
            createdAt: $audit->getCreatedAt(),
            updatedAt: $audit->getUpdatedAt(),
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
