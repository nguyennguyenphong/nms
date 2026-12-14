<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class Like extends BaseEntity
{
    use HasAuditMetadata;

    private string $likeableType;

    private int $likeableId;

    private int $userId;

    private string $reactionType;

    public function __construct(
        int $id,
        string $likeableType,
        int $likeableId,
        int $userId,
        string $reactionType,
        ?Carbon $createdAt
    ) {
        $this->id = $id;
        $this->likeableType = $likeableType;
        $this->likeableId = $likeableId;
        $this->userId = $userId;
        $this->reactionType = $reactionType;
        $this->audit = new AuditMetadata(createdAt: $createdAt);
    }

    public static function create(
        ?string $likeableType,
        ?int $likeableId,
        ?int $userId,
        ?string $reactionType
    ): self {
        return new self(
            0,
            (string) $likeableType,
            (int) $likeableId,
            (int) $userId,
            (string) $reactionType,
            null
        );
    }

    public static function update(
        int $id,
        ?string $likeableType,
        ?int $likeableId,
        ?int $userId,
        ?string $reactionType
    ): self {
        return new self(
            $id,
            (string) $likeableType,
            (int) $likeableId,
            (int) $userId,
            (string) $reactionType,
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
            likeableType: (string) ($attributes['likeable_type'] ?? ''),
            likeableId: (int) ($attributes['likeable_id'] ?? 0),
            userId: (int) ($attributes['user_id'] ?? 0),
            reactionType: (string) ($attributes['reaction_type'] ?? ''),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
        );
    }

    public function getLikeableType(): string
    {
        return $this->likeableType;
    }

    public function getLikeableId(): int
    {
        return $this->likeableId;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getReactionType(): string
    {
        return $this->reactionType;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }
}
