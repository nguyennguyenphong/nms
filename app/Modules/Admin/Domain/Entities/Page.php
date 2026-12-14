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
        ?string $metaTitle,
        ?string $metaDescription,
        bool $isActive,
        bool $isSystem,
        ?string $version,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->slug = $slug;
        $this->content = $content;
        $this->metaTitle = $metaTitle;
        $this->metaDescription = $metaDescription;
        $this->isActive = $isActive;
        $this->isSystem = $isSystem;
        $this->version = $version;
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
        ?string $title,
        ?string $slug,
        ?string $content,
        ?string $metaTitle,
        ?string $metaDescription,
        ?bool $isActive,
        ?bool $isSystem,
        ?string $version,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) ($title ?? ''),
            (string) ($slug ?? ''),
            (string) ($content ?? ''),
            $metaTitle,
            $metaDescription,
            (bool) ($isActive ?? true),
            (bool) ($isSystem ?? false),
            $version,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $title,
        ?string $slug,
        ?string $content,
        ?string $metaTitle,
        ?string $metaDescription,
        ?bool $isActive,
        ?bool $isSystem,
        ?string $version,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) ($title ?? ''),
            (string) ($slug ?? ''),
            (string) ($content ?? ''),
            $metaTitle,
            $metaDescription,
            (bool) ($isActive ?? true),
            (bool) ($isSystem ?? false),
            $version,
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
            title: (string) ($attributes['title'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            content: (string) ($attributes['content'] ?? ''),
            metaTitle: isset($attributes['meta_title']) ? (string) $attributes['meta_title'] : null,
            metaDescription: isset($attributes['meta_description']) ? (string) $attributes['meta_description'] : null,
            isActive: (bool) ($attributes['is_active'] ?? true),
            isSystem: (bool) ($attributes['is_system'] ?? false),
            version: isset($attributes['version']) ? (string) $attributes['version'] : null,
            deletedAt: $audit->getDeletedAt(),
            createdAt: $audit->getCreatedAt(),
            updatedAt: $audit->getUpdatedAt(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
