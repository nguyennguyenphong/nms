<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a polymorphic taggable relation.
 */
class Taggable extends BaseEntity
{
    use HasAuditMetadata;

    private int $tagId;

    private string $taggableType;

    private int $taggableId;

    public function __construct(
        int $id,
        int $tagId,
        string $taggableType,
        int $taggableId,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt
    ) {
        $this->id = $id;
        $this->tagId = $tagId;
        $this->taggableType = $taggableType;
        $this->taggableId = $taggableId;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
        );
    }

    public static function create(
        ?int $tagId,
        ?string $taggableType,
        ?int $taggableId
    ): self {
        return new self(
            0,
            (int) ($tagId ?? 0),
            (string) ($taggableType ?? ''),
            (int) ($taggableId ?? 0),
            null,
            null,
            null
        );
    }

    public static function update(
        int $id,
        ?int $tagId,
        ?string $taggableType,
        ?int $taggableId
    ): self {
        return new self(
            $id,
            (int) ($tagId ?? 0),
            (string) ($taggableType ?? ''),
            (int) ($taggableId ?? 0),
            null,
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
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            tagId: (int) ($attributes['tag_id'] ?? 0),
            taggableType: (string) ($attributes['taggable_type'] ?? ''),
            taggableId: (int) ($attributes['taggable_id'] ?? 0),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
        );
    }

    public function getTagId(): int
    {
        return $this->tagId;
    }

    public function getTaggableType(): string
    {
        return $this->taggableType;
    }

    public function getTaggableId(): int
    {
        return $this->taggableId;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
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
