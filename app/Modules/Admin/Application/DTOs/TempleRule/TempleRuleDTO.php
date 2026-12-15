<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleRule;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/** Data transfer object for TempleRule operations. */
class TempleRuleDTO extends BaseDTO
{
    public function __construct(
        public readonly string $motto,
        public readonly ?string $description,
        public readonly string $preamble,
        public readonly string $generalRegulations,
        public readonly ?string $retreatantRules,
        public readonly ?string $note,
        public readonly string $scheduleContent,
        public readonly ?string $prohibitedItems,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            motto: (string) ($data['motto'] ?? ''),
            description: self::nullableTrimmedString($data['description'] ?? null),
            preamble: (string) ($data['preamble'] ?? ''),
            generalRegulations: (string) ($data['general_regulations'] ?? ''),
            retreatantRules: self::nullableTrimmedString($data['retreatant_rules'] ?? null),
            note: self::nullableTrimmedString($data['note'] ?? null),
            scheduleContent: (string) ($data['schedule_content'] ?? ''),
            prohibitedItems: self::nullableTrimmedString($data['prohibited_items'] ?? null),
            isActive: self::parseBool($data['is_active'] ?? null, true),
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : 0,
            createdBy: $userId,
            updatedBy: $userId,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        return new self(
            id: $id,
            motto: (string) ($data['motto'] ?? ''),
            description: self::nullableTrimmedString($data['description'] ?? null),
            preamble: (string) ($data['preamble'] ?? ''),
            generalRegulations: (string) ($data['general_regulations'] ?? ''),
            retreatantRules: self::nullableTrimmedString($data['retreatant_rules'] ?? null),
            note: self::nullableTrimmedString($data['note'] ?? null),
            scheduleContent: (string) ($data['schedule_content'] ?? ''),
            prohibitedItems: self::nullableTrimmedString($data['prohibited_items'] ?? null),
            isActive: self::parseBool($data['is_active'] ?? null, true),
            displayOrder: isset($data['display_order']) ? (int) $data['display_order'] : 0,
            version: (int) ($data['version'] ?? 1),
            updatedBy: $userId,
            operation: 'update',
        );
    }

    private static function nullableTrimmedString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'update' => $this->toUpdateArray(),
            default => $this->toCreateArray(),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function toCreateArray(): array
    {
        return [
            'motto' => $this->motto,
            'description' => $this->description,
            'preamble' => $this->preamble,
            'general_regulations' => $this->generalRegulations,
            'retreatant_rules' => $this->retreatantRules,
            'note' => $this->note,
            'schedule_content' => $this->scheduleContent,
            'prohibited_items' => $this->prohibitedItems,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function toUpdateArray(): array
    {
        return [
            'id' => $this->id,
            'motto' => $this->motto,
            'description' => $this->description,
            'preamble' => $this->preamble,
            'general_regulations' => $this->generalRegulations,
            'retreatant_rules' => $this->retreatantRules,
            'note' => $this->note,
            'schedule_content' => $this->scheduleContent,
            'prohibited_items' => $this->prohibitedItems,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
            'updated_by' => $this->updatedBy,
        ];
    }
}
