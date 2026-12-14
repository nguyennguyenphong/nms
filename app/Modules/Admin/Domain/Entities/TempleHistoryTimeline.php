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
        int $historyYear,
        string $historyTimelineName,
        string $description,
        bool $isActive,
        int $displayOrder,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->historyYear = $historyYear;
        $this->historyTimelineName = $historyTimelineName;
        $this->description = $description;
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;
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
        ?int $historyYear,
        ?string $historyTimelineName,
        ?string $description,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (int) ($historyYear ?? 0),
            (string) ($historyTimelineName ?? ''),
            (string) ($description ?? ''),
            (bool) ($isActive ?? true),
            (int) ($displayOrder ?? 0),
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $historyYear,
        ?string $historyTimelineName,
        ?string $description,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (int) ($historyYear ?? 0),
            (string) ($historyTimelineName ?? ''),
            (string) ($description ?? ''),
            (bool) ($isActive ?? true),
            (int) ($displayOrder ?? 0),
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
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            historyYear: (int) ($attributes['history_year'] ?? 0),
            historyTimelineName: (string) ($attributes['history_timeline_name'] ?? ''),
            description: (string) ($attributes['description'] ?? ''),
            isActive: (bool) ($attributes['is_active'] ?? true),
            displayOrder: (int) ($attributes['display_order'] ?? 0),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
