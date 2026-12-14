<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class Bookmark extends BaseEntity
{
    use HasAuditMetadata;

    private int $userId;

    private string $bookmarkableType;

    private int $bookmarkableId;

    public function __construct(
        int $id,
        int $userId,
        string $bookmarkableType,
        int $bookmarkableId,
        ?Carbon $createdAt
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->bookmarkableType = $bookmarkableType;
        $this->bookmarkableId = $bookmarkableId;
        $this->audit = new AuditMetadata(createdAt: $createdAt);
    }

    public static function create(
        ?int $userId,
        ?string $bookmarkableType,
        ?int $bookmarkableId
    ): self {
        return new self(
            0,
            (int) $userId,
            (string) $bookmarkableType,
            (int) $bookmarkableId,
            null
        );
    }

    public static function update(
        int $id,
        ?int $userId,
        ?string $bookmarkableType,
        ?int $bookmarkableId
    ): self {
        return new self(
            $id,
            (int) $userId,
            (string) $bookmarkableType,
            (int) $bookmarkableId,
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
            userId: (int) ($attributes['user_id'] ?? 0),
            bookmarkableType: (string) ($attributes['bookmarkable_type'] ?? ''),
            bookmarkableId: (int) ($attributes['bookmarkable_id'] ?? 0),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
        );
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getBookmarkableType(): string
    {
        return $this->bookmarkableType;
    }

    public function getBookmarkableId(): int
    {
        return $this->bookmarkableId;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }
}
