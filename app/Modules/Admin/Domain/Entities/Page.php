<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a CMS page.
 */
class Page extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private string $title;

    private string $slug;

    private string $content;

    private ?string $metaTitle;

    private ?string $metaDescription;

    private bool $isSystem;

    private ?string $version;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $title,
        string $slug,
        string $content,
        ?string $meta_title,
        ?string $meta_description,
        bool $is_active,
        bool $is_system,
        ?string $version,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->slug = $slug;
        $this->content = $content;
        $this->metaTitle = $meta_title;
        $this->metaDescription = $meta_description;
        $this->isActive = $is_active;
        $this->isSystem = $is_system;
        $this->version = $version;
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
        ?string $title,
        ?string $slug,
        ?string $content,
        ?string $meta_title,
        ?string $meta_description,
        ?bool $is_active,
        ?bool $is_system,
        ?string $version,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) ($title ?? ''),
            (string) ($slug ?? ''),
            (string) ($content ?? ''),
            $meta_title,
            $meta_description,
            (bool) ($is_active ?? true),
            (bool) ($is_system ?? false),
            $version,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $title,
        ?string $slug,
        ?string $content,
        ?string $meta_title,
        ?string $meta_description,
        ?bool $is_active,
        ?bool $is_system,
        ?string $version,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) ($title ?? ''),
            (string) ($slug ?? ''),
            (string) ($content ?? ''),
            $meta_title,
            $meta_description,
            (bool) ($is_active ?? true),
            (bool) ($is_system ?? false),
            $version,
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
            title: (string) ($attributes['title'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            content: (string) ($attributes['content'] ?? ''),
            meta_title: isset($attributes['meta_title']) ? (string) $attributes['meta_title'] : null,
            meta_description: isset($attributes['meta_description']) ? (string) $attributes['meta_description'] : null,
            is_active: (bool) ($attributes['is_active'] ?? true),
            is_system: (bool) ($attributes['is_system'] ?? false),
            version: isset($attributes['version']) ? (string) $attributes['version'] : null,
            deleted_at: $audit->getDeletedAt(),
            created_at: $audit->getCreatedAt(),
            updated_at: $audit->getUpdatedAt(),
            created_by: $audit->getCreatedBy(),
            updated_by: $audit->getUpdatedBy(),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getMetaTitle(): ?string
    {
        return $this->metaTitle;
    }

    public function getMetaDescription(): ?string
    {
        return $this->metaDescription;
    }

    public function getIsSystem(): bool
    {
        return $this->isSystem;
    }

    public function getVersion(): ?string
    {
        return $this->version;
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
