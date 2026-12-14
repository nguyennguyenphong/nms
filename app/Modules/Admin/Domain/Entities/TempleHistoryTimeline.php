<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple history timeline milestone.
 */
class TempleHistoryTimeline extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private int $historyYear;

    private string $historyTimelineName;

    private string $description;

    private int $displayOrder;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        int $history_year,
        string $history_timeline_name,
        string $description,
        bool $is_active,
        int $display_order,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->historyYear = $history_year;
        $this->historyTimelineName = $history_timeline_name;
        $this->description = $description;
        $this->isActive = $is_active;
        $this->displayOrder = $display_order;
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
        ?int $history_year,
        ?string $history_timeline_name,
        ?string $description,
        ?bool $is_active,
        ?int $display_order,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (int) ($history_year ?? 0),
            (string) ($history_timeline_name ?? ''),
            (string) ($description ?? ''),
            (bool) ($is_active ?? true),
            (int) ($display_order ?? 0),
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?int $history_year,
        ?string $history_timeline_name,
        ?string $description,
        ?bool $is_active,
        ?int $display_order,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (int) ($history_year ?? 0),
            (string) ($history_timeline_name ?? ''),
            (string) ($description ?? ''),
            (bool) ($is_active ?? true),
            (int) ($display_order ?? 0),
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
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            history_year: (int) ($attributes['history_year'] ?? 0),
            history_timeline_name: (string) ($attributes['history_timeline_name'] ?? ''),
            description: (string) ($attributes['description'] ?? ''),
            is_active: (bool) ($attributes['is_active'] ?? true),
            display_order: (int) ($attributes['display_order'] ?? 0),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getHistoryYear(): int
    {
        return $this->historyYear;
    }

    public function getHistoryTimelineName(): string
    {
        return $this->historyTimelineName;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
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
