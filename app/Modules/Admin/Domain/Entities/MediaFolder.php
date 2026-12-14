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
        ?int $parentId,
        string $name,
        ?string $slug,
        string $path,
        ?string $description,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->parentId = $parentId;
        $this->name = $name;
        $this->slug = $slug;
        $this->path = $path;
        $this->description = $description;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?int $parentId,
        ?string $name,
        ?string $slug,
        ?string $path,
        ?string $description,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            $parentId,
            (string) ($name ?? ''),
            $slug,
            (string) ($path ?? ''),
            $description,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $parentId,
        ?string $name,
        ?string $slug,
        ?string $path,
        ?string $description,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            $parentId,
            (string) ($name ?? ''),
            $slug,
            (string) ($path ?? ''),
            $description,
            null,
            null,
            null,
            null,
            $updatedBy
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
            parentId: self::parseNullableInt($attributes['parent_id'] ?? null),
            name: (string) ($attributes['name'] ?? ''),
            slug: isset($attributes['slug']) ? (string) $attributes['slug'] : null,
            path: (string) ($attributes['path'] ?? ''),
            description: isset($attributes['description']) ? (string) $attributes['description'] : null,
            deletedAt: $audit->getDeletedAt(),
            createdAt: $audit->getCreatedAt(),
            updatedAt: $audit->getUpdatedAt(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
