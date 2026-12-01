<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleMenu
{
    private int $id;

    private array $title;

    private ?string $slug;

    private ?string $link;

    private ?string $icon;

    private string $target;

    private ?int $parent_id;

    private int $display_order;

    private int $depth;

    private string $guard_name;

    private string $visibility;

    private string $type;

    private ?int $reference_id;

    private bool $is_active;

    private bool $is_system;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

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
        $this->parent_id = $parent_id;
        $this->display_order = $display_order;
        $this->depth = $depth;
        $this->guard_name = $guard_name;
        $this->visibility = $visibility;
        $this->type = $type;
        $this->reference_id = $reference_id;
        $this->is_active = $is_active;
        $this->is_system = $is_system;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
    }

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

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): array
    {
        return $this->title;
    }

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
        return $this->parent_id;
    }

    public function getDisplayOrder(): int
    {
        return $this->display_order;
    }

    public function getDepth(): int
    {
        return $this->depth;
    }

    public function getGuardName(): string
    {
        return $this->guard_name;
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
        return $this->reference_id;
    }

    public function getIsActive(): bool
    {
        return $this->is_active;
    }

    public function getIsSystem(): bool
    {
        return $this->is_system;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }
}
