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
        int $tag_id,
        string $taggable_type,
        int $taggable_id,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at
    ) {
        $this->id = $id;
        $this->tagId = $tag_id;
        $this->taggableType = $taggable_type;
        $this->taggableId = $taggable_id;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
        );
    }

    public static function create(
        ?int $tag_id,
        ?string $taggable_type,
        ?int $taggable_id
    ): self {
        return new self(
            0,
            (int) ($tag_id ?? 0),
            (string) ($taggable_type ?? ''),
            (int) ($taggable_id ?? 0),
            null,
            null,
            null
        );
    }

    public static function update(
        int $id,
        ?int $tag_id,
        ?string $taggable_type,
        ?int $taggable_id
    ): self {
        return new self(
            $id,
            (int) ($tag_id ?? 0),
            (string) ($taggable_type ?? ''),
            (int) ($taggable_id ?? 0),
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
            tag_id: (int) ($attributes['tag_id'] ?? 0),
            taggable_type: (string) ($attributes['taggable_type'] ?? ''),
            taggable_id: (int) ($attributes['taggable_id'] ?? 0),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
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
