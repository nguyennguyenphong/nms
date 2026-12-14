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
        string $likeable_type,
        int $likeable_id,
        int $user_id,
        string $reaction_type,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->likeableType = $likeable_type;
        $this->likeableId = $likeable_id;
        $this->userId = $user_id;
        $this->reactionType = $reaction_type;
        $this->audit = new AuditMetadata(createdAt: $created_at);
    }

    public static function create(
        ?string $likeable_type,
        ?int $likeable_id,
        ?int $user_id,
        ?string $reaction_type
    ): self {
        return new self(
            0,
            (string) $likeable_type,
            (int) $likeable_id,
            (int) $user_id,
            (string) $reaction_type,
            null
        );
    }

    public static function update(
        int $id,
        ?string $likeable_type,
        ?int $likeable_id,
        ?int $user_id,
        ?string $reaction_type
    ): self {
        return new self(
            $id,
            (string) $likeable_type,
            (int) $likeable_id,
            (int) $user_id,
            (string) $reaction_type,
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
            likeable_type: (string) ($attributes['likeable_type'] ?? ''),
            likeable_id: (int) ($attributes['likeable_id'] ?? 0),
            user_id: (int) ($attributes['user_id'] ?? 0),
            reaction_type: (string) ($attributes['reaction_type'] ?? ''),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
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
