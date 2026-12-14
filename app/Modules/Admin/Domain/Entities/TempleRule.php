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
        string $general_regulations,
        ?string $retreatant_rules,
        string $schedule_content,
        ?string $prohibited_items,
        ?string $note,
        bool $is_active,
        int $display_order,
        int $version,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->motto = $motto;
        $this->description = $description;
        $this->preamble = $preamble;
        $this->generalRegulations = $general_regulations;
        $this->retreatantRules = $retreatant_rules;
        $this->scheduleContent = $schedule_content;
        $this->prohibitedItems = $prohibited_items;
        $this->note = $note;
        $this->isActive = $is_active;
        $this->displayOrder = $display_order;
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
        ?string $motto,
        ?string $description,
        ?string $preamble,
        ?string $general_regulations,
        ?string $retreatant_rules,
        ?string $schedule_content,
        ?string $prohibited_items,
        ?string $note,
        ?bool $is_active,
        ?int $display_order,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            id: 0,
            motto: (string) ($motto ?? ''),
            description: $description,
            preamble: (string) ($preamble ?? ''),
            general_regulations: (string) ($general_regulations ?? ''),
            retreatant_rules: $retreatant_rules,
            schedule_content: (string) ($schedule_content ?? ''),
            prohibited_items: $prohibited_items,
            note: $note,
            is_active: (bool) ($is_active ?? true),
            display_order: (int) ($display_order ?? 1),
            version: 1,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $motto,
        ?string $description,
        ?string $preamble,
        ?string $general_regulations,
        ?string $retreatant_rules,
        ?string $schedule_content,
        ?string $prohibited_items,
        ?string $note,
        ?bool $is_active,
        ?int $display_order,
        ?int $version,
        ?int $updated_by
    ): self {
        return new self(
            id: $id,
            motto: (string) ($motto ?? ''),
            description: $description,
            preamble: (string) ($preamble ?? ''),
            general_regulations: (string) ($general_regulations ?? ''),
            retreatant_rules: $retreatant_rules,
            schedule_content: (string) ($schedule_content ?? ''),
            prohibited_items: $prohibited_items,
            note: $note,
            is_active: (bool) ($is_active ?? true),
            display_order: (int) ($display_order ?? 1),
            version: (int) ($version ?? 1),
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by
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
            general_regulations: (string) ($attributes['general_regulations'] ?? ''),
            retreatant_rules: isset($attributes['retreatant_rules']) ? (string) $attributes['retreatant_rules'] : null,
            schedule_content: (string) ($attributes['schedule_content'] ?? ''),
            prohibited_items: isset($attributes['prohibited_items']) ? (string) $attributes['prohibited_items'] : null,
            note: self::normalizeNullableString($attributes['note'] ?? null),
            is_active: (bool) ($attributes['is_active'] ?? true),
            display_order: (int) ($attributes['display_order'] ?? 1),
            version: (int) ($attributes['version'] ?? 1),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
