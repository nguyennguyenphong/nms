<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple navigation menu item.
 */
class TempleMenu extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    /**
     * @var array<string, mixed>
     */
    private array $title;

    private ?string $slug;

    private ?string $link;

    private ?string $icon;

    private string $target;

    private ?int $parentId;

    private int $displayOrder;

    private int $depth;

    private string $guardName;

    private string $visibility;

    private string $type;

    private ?int $referenceId;

    private bool $isSystem;

    private ?string $createdName;

    private ?string $updatedName;

    /**
     * @param  array<string, mixed>  $title
     */
    public function __construct(
        int $id,
        array $title,
        ?string $slug,
        ?string $link,
        ?string $icon,
        string $target,
        ?int $parentId,
        int $displayOrder,
        int $depth,
        string $guardName,
        string $visibility,
        string $type,
        ?int $referenceId,
        bool $isActive,
        bool $isSystem,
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
        $this->link = $link;
        $this->icon = $icon;
        $this->target = $target;
        $this->parentId = $parentId;
        $this->displayOrder = $displayOrder;
        $this->depth = $depth;
        $this->guardName = $guardName;
        $this->visibility = $visibility;
        $this->type = $type;
        $this->referenceId = $referenceId;
        $this->isActive = $isActive;
        $this->isSystem = $isSystem;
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

    /**
     * @param  array<string, mixed>|string  $title
     */
    public static function create(
        array|string $title,
        ?string $slug,
        ?string $link,
        ?string $icon,
        string $target,
        ?int $parentId,
        int $displayOrder,
        int $depth,
        string $guardName,
        string $visibility,
        string $type,
        ?int $referenceId,
        bool $isActive,
        bool $isSystem,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            self::normalizeTitle($title),
            $slug,
            $link,
            $icon,
            $target,
            $parentId,
            $displayOrder,
            $depth,
            $guardName,
            $visibility,
            $type,
            $referenceId,
            $isActive,
            $isSystem,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    /**
     * @param  array<string, mixed>|string  $title
     */
    public static function update(
        int $id,
        array|string $title,
        ?string $slug,
        ?string $link,
        ?string $icon,
        string $target,
        ?int $parentId,
        int $displayOrder,
        int $depth,
        string $guardName,
        string $visibility,
        string $type,
        ?int $referenceId,
        bool $isActive,
        bool $isSystem,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            self::normalizeTitle($title),
            $slug,
            $link,
            $icon,
            $target,
            $parentId,
            $displayOrder,
            $depth,
            $guardName,
            $visibility,
            $type,
            $referenceId,
            $isActive,
            $isSystem,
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
        $rawTitle = $attributes['title'] ?? [];
        $title = is_array($rawTitle) ? $rawTitle : self::normalizeTitle((string) $rawTitle);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            title: $title,
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
            link: self::normalizeNullableString($attributes['link'] ?? null),
            icon: self::normalizeNullableString($attributes['icon'] ?? null),
            target: (string) ($attributes['target'] ?? '_self'),
            parentId: self::parseNullableInt($attributes['parent_id'] ?? null),
            displayOrder: (int) ($attributes['display_order'] ?? 0),
            depth: (int) ($attributes['depth'] ?? 0),
            guardName: (string) ($attributes['guard_name'] ?? 'web'),
            visibility: (string) ($attributes['visibility'] ?? 'public'),
            type: (string) ($attributes['type'] ?? 'custom'),
            referenceId: self::parseNullableInt($attributes['reference_id'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            isSystem: (bool) ($attributes['is_system'] ?? false),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function getTitle(): array
    {
        return $this->title;
    }

    /**
     * @param  array<string, mixed>|string  $title
     * @return array<string, mixed>
     */
    private static function normalizeTitle(array|string $title): array
    {
        return is_array($title) ? $title : ['vi' => $title];
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getLink(): ?string
    {
        return $this->link;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getTarget(): string
    {
        return $this->target;
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
    }

    public function getDepth(): int
    {
        return $this->depth;
    }

    public function getGuardName(): string
    {
        return $this->guardName;
    }

    public function getVisibility(): string
    {
        return $this->visibility;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getReferenceId(): ?int
    {
        return $this->referenceId;
    }

    public function getIsSystem(): bool
    {
        return $this->isSystem;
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
