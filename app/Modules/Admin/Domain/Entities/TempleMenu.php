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
        ?int $parent_id,
        int $display_order,
        int $depth,
        string $guard_name,
        string $visibility,
        string $type,
        ?int $reference_id,
        bool $is_active,
        bool $is_system,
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
        $this->link = $link;
        $this->icon = $icon;
        $this->target = $target;
        $this->parentId = $parent_id;
        $this->displayOrder = $display_order;
        $this->depth = $depth;
        $this->guardName = $guard_name;
        $this->visibility = $visibility;
        $this->type = $type;
        $this->referenceId = $reference_id;
        $this->isActive = $is_active;
        $this->isSystem = $is_system;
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

    /**
     * @param  array<string, mixed>|string  $title
     */
    public static function create(
        array|string $title,
        ?string $slug,
        ?string $link,
        ?string $icon,
        string $target,
        ?int $parent_id,
        int $display_order,
        int $depth,
        string $guard_name,
        string $visibility,
        string $type,
        ?int $reference_id,
        bool $is_active,
        bool $is_system,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            self::normalizeTitle($title),
            $slug,
            $link,
            $icon,
            $target,
            $parent_id,
            $display_order,
            $depth,
            $guard_name,
            $visibility,
            $type,
            $reference_id,
            $is_active,
            $is_system,
            null,
            null,
            null,
            $created_by,
            $updated_by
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
        ?int $parent_id,
        int $display_order,
        int $depth,
        string $guard_name,
        string $visibility,
        string $type,
        ?int $reference_id,
        bool $is_active,
        bool $is_system,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            self::normalizeTitle($title),
            $slug,
            $link,
            $icon,
            $target,
            $parent_id,
            $display_order,
            $depth,
            $guard_name,
            $visibility,
            $type,
            $reference_id,
            $is_active,
            $is_system,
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
        $rawTitle = $attributes['title'] ?? [];
        $title = is_array($rawTitle) ? $rawTitle : self::normalizeTitle((string) $rawTitle);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            title: $title,
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
            link: self::normalizeNullableString($attributes['link'] ?? null),
            icon: self::normalizeNullableString($attributes['icon'] ?? null),
            target: (string) ($attributes['target'] ?? '_self'),
            parent_id: self::parseNullableInt($attributes['parent_id'] ?? null),
            display_order: (int) ($attributes['display_order'] ?? 0),
            depth: (int) ($attributes['depth'] ?? 0),
            guard_name: (string) ($attributes['guard_name'] ?? 'web'),
            visibility: (string) ($attributes['visibility'] ?? 'public'),
            type: (string) ($attributes['type'] ?? 'custom'),
            reference_id: self::parseNullableInt($attributes['reference_id'] ?? null),
            is_active: (bool) ($attributes['is_active'] ?? true),
            is_system: (bool) ($attributes['is_system'] ?? false),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
