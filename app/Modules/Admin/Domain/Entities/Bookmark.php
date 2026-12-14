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
        int $user_id,
        string $bookmarkable_type,
        int $bookmarkable_id,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->userId = $user_id;
        $this->bookmarkableType = $bookmarkable_type;
        $this->bookmarkableId = $bookmarkable_id;
        $this->audit = new AuditMetadata(createdAt: $created_at);
    }

    public static function create(
        ?int $user_id,
        ?string $bookmarkable_type,
        ?int $bookmarkable_id
    ): self {
        return new self(
            0,
            (int) $user_id,
            (string) $bookmarkable_type,
            (int) $bookmarkable_id,
            null
        );
    }

    public static function update(
        int $id,
        ?int $user_id,
        ?string $bookmarkable_type,
        ?int $bookmarkable_id
    ): self {
        return new self(
            $id,
            (int) $user_id,
            (string) $bookmarkable_type,
            (int) $bookmarkable_id,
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
            user_id: (int) ($attributes['user_id'] ?? 0),
            bookmarkable_type: (string) ($attributes['bookmarkable_type'] ?? ''),
            bookmarkable_id: (int) ($attributes['bookmarkable_id'] ?? 0),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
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
