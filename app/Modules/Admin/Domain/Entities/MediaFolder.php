<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a media folder.
 */
class MediaFolder extends BaseEntity
{
    use HasAuditMetadata;

    private ?int $parentId;

    private string $name;

    private ?string $slug;

    private string $path;

    private ?string $description;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        ?int $parent_id,
        string $name,
        ?string $slug,
        string $path,
        ?string $description,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->parentId = $parent_id;
        $this->name = $name;
        $this->slug = $slug;
        $this->path = $path;
        $this->description = $description;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    public static function create(
        ?int $parent_id,
        ?string $name,
        ?string $slug,
        ?string $path,
        ?string $description,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $parent_id,
            (string) ($name ?? ''),
            $slug,
            (string) ($path ?? ''),
            $description,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?int $parent_id,
        ?string $name,
        ?string $slug,
        ?string $path,
        ?string $description,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $parent_id,
            (string) ($name ?? ''),
            $slug,
            (string) ($path ?? ''),
            $description,
            null,
            null,
            null,
            null,
            $updated_by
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
            parent_id: self::parseNullableInt($attributes['parent_id'] ?? null),
            name: (string) ($attributes['name'] ?? ''),
            slug: isset($attributes['slug']) ? (string) $attributes['slug'] : null,
            path: (string) ($attributes['path'] ?? ''),
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            deleted_at: $audit->getDeletedAt(),
            created_at: $audit->getCreatedAt(),
            updated_at: $audit->getUpdatedAt(),
            created_by: $audit->getCreatedBy(),
            updated_by: $audit->getUpdatedBy(),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getDescription(): ?string
    {
        return $this->description;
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

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}
