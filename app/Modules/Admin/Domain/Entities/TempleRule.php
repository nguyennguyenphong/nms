<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple rule.
 */
class TempleRule extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;
    use HasVersion;

    private string $motto;

    private ?string $description;

    private string $preamble;

    private string $generalRegulations;

    private ?string $retreatantRules;

    private string $scheduleContent;

    private ?string $prohibitedItems;

    private ?string $note;

    private int $displayOrder;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $motto,
        ?string $description,
        string $preamble,
        string $generalRegulations,
        ?string $retreatantRules,
        string $scheduleContent,
        ?string $prohibitedItems,
        ?string $note,
        bool $isActive,
        int $displayOrder,
        int $version,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->motto = $motto;
        $this->description = $description;
        $this->preamble = $preamble;
        $this->generalRegulations = $generalRegulations;
        $this->retreatantRules = $retreatantRules;
        $this->scheduleContent = $scheduleContent;
        $this->prohibitedItems = $prohibitedItems;
        $this->note = $note;
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;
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
        ?string $motto,
        ?string $description,
        ?string $preamble,
        ?string $generalRegulations,
        ?string $retreatantRules,
        ?string $scheduleContent,
        ?string $prohibitedItems,
        ?string $note,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            id: 0,
            motto: (string) ($motto ?? ''),
            description: $description,
            preamble: (string) ($preamble ?? ''),
            generalRegulations: (string) ($generalRegulations ?? ''),
            retreatantRules: $retreatantRules,
            scheduleContent: (string) ($scheduleContent ?? ''),
            prohibitedItems: $prohibitedItems,
            note: $note,
            isActive: (bool) ($isActive ?? true),
            displayOrder: (int) ($displayOrder ?? 1),
            version: 1,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: $createdBy,
            updatedBy: $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $motto,
        ?string $description,
        ?string $preamble,
        ?string $generalRegulations,
        ?string $retreatantRules,
        ?string $scheduleContent,
        ?string $prohibitedItems,
        ?string $note,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $version,
        ?int $updatedBy
    ): self {
        return new self(
            id: $id,
            motto: (string) ($motto ?? ''),
            description: $description,
            preamble: (string) ($preamble ?? ''),
            generalRegulations: (string) ($generalRegulations ?? ''),
            retreatantRules: $retreatantRules,
            scheduleContent: (string) ($scheduleContent ?? ''),
            prohibitedItems: $prohibitedItems,
            note: $note,
            isActive: (bool) ($isActive ?? true),
            displayOrder: (int) ($displayOrder ?? 1),
            version: (int) ($version ?? 1),
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: null,
            updatedBy: $updatedBy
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
            motto: (string) ($attributes['motto'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            preamble: (string) ($attributes['preamble'] ?? ''),
            generalRegulations: (string) ($attributes['general_regulations'] ?? ''),
            retreatantRules: isset($attributes['retreatant_rules']) ? (string) $attributes['retreatant_rules'] : null,
            scheduleContent: (string) ($attributes['schedule_content'] ?? ''),
            prohibitedItems: isset($attributes['prohibited_items']) ? (string) $attributes['prohibited_items'] : null,
            note: self::normalizeNullableString($attributes['note'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            displayOrder: (int) ($attributes['display_order'] ?? 1),
            version: (int) ($attributes['version'] ?? 1),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getMotto(): string
    {
        return $this->motto;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPreamble(): string
    {
        return $this->preamble;
    }

    public function getGeneralRegulations(): string
    {
        return $this->generalRegulations;
    }

    public function getRetreatantRules(): ?string
    {
        return $this->retreatantRules;
    }

    public function getScheduleContent(): string
    {
        return $this->scheduleContent;
    }

    public function getProhibitedItems(): ?string
    {
        return $this->prohibitedItems;
    }

    public function getNote(): ?string
    {
        return $this->note;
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
