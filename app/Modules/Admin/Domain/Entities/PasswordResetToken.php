<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a password reset token.
 */
class PasswordResetToken extends BaseEntity
{
    use HasAuditMetadata;

    private string $email;

    private string $token;

    private ?Carbon $expiresAt;

    private ?Carbon $usedAt;

    public function __construct(
        int $id,
        string $email,
        string $token,
        ?Carbon $expiresAt,
        ?Carbon $usedAt,
        ?Carbon $createdAt
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->token = $token;
        $this->expiresAt = $expiresAt;
        $this->usedAt = $usedAt;
        $this->audit = new AuditMetadata(
            createdAt: $createdAt,
        );
    }

    public static function create(
        ?string $email,
        ?string $token,
        ?Carbon $expiresAt,
        ?Carbon $usedAt
    ): self {
        return new self(
            0,
            (string) ($email ?? ''),
            (string) ($token ?? ''),
            $expiresAt,
            $usedAt,
            null
        );
    }

    public static function update(
        int $id,
        ?string $email,
        ?string $token,
        ?Carbon $expiresAt,
        ?Carbon $usedAt
    ): self {
        return new self(
            $id,
            (string) ($email ?? ''),
            (string) ($token ?? ''),
            $expiresAt,
            $usedAt,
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
            email: (string) ($attributes['email'] ?? ''),
            token: (string) ($attributes['token'] ?? ''),
            expiresAt: self::parseNullableCarbon($attributes['expires_at'] ?? null),
            usedAt: self::parseNullableCarbon($attributes['used_at'] ?? null),
            createdAt: $audit->getCreatedAt(),
        );
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function getExpiresAt(): ?Carbon
    {
        return $this->expiresAt;
    }

    public function getUsedAt(): ?Carbon
    {
        return $this->usedAt;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }
}
