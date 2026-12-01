<?php

namespace App\Modules\Admin\Application\DTOs\TempleRule;

/** Data transfer object for TempleRule operations. */
class TempleRuleDTO
{
    public function __construct(
        public readonly string $code,
        public readonly string $motto,
        public readonly ?string $description,
        public readonly string $preamble,
        public readonly string $general_regulations,
        public readonly string $retreatant_rules,
        public readonly ?string $note,
        public readonly string $schedule_content,
        public readonly ?string $prohibited_items,
        public readonly int $is_active,
        public readonly int $display_order,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            code: (string) ($data['code'] ?? ''),
            motto: (string) ($data['motto'] ?? ''),
            description: isset($data['description']) ? (string) $data['description'] : null,
            preamble: (string) ($data['preamble'] ?? ''),
            general_regulations: (string) ($data['general_regulations'] ?? ''),
            retreatant_rules: (string) ($data['retreatant_rules'] ?? ''),
            note: isset($data['note']) ? (string) $data['note'] : null,
            schedule_content: (string) ($data['schedule_content'] ?? ''),
            prohibited_items: isset($data['prohibited_items']) ? (string) $data['prohibited_items'] : null,
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1, // Mặc định kích hoạt nếu không truyền
            display_order: isset($data['display_order']) ? (int) $data['display_order'] : 0,
            created_by: $userId,
            updated_by: $userId, operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        return new self(
            id: $id,
            code: (string) ($data['code'] ?? ''),
            motto: (string) ($data['motto'] ?? ''),
            description: isset($data['description']) ? (string) $data['description'] : null,
            preamble: (string) ($data['preamble'] ?? ''),
            general_regulations: (string) ($data['general_regulations'] ?? ''),
            retreatant_rules: (string) ($data['retreatant_rules'] ?? ''),
            note: isset($data['note']) ? (string) $data['note'] : null,
            schedule_content: (string) ($data['schedule_content'] ?? ''),
            prohibited_items: isset($data['prohibited_items']) ? (string) $data['prohibited_items'] : null,
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            display_order: isset($data['display_order']) ? (int) $data['display_order'] : 0,
            version: (int) ($data['version'] ?? 1),
            updated_by: $userId, operation: 'update');
    }

    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'update' => $this->toUpdateArray(),
            default => $this->toCreateArray(),
        };
    }

    private function toCreateArray(): array
    {
        return [
            'code' => $this->code,
            'motto' => $this->motto,
            'description' => $this->description,
            'preamble' => $this->preamble,
            'general_regulations' => $this->general_regulations,
            'retreatant_rules' => $this->retreatant_rules,
            'note' => $this->note,
            'schedule_content' => $this->schedule_content,
            'prohibited_items' => $this->prohibited_items,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }

    private function toUpdateArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'motto' => $this->motto,
            'description' => $this->description,
            'preamble' => $this->preamble,
            'general_regulations' => $this->general_regulations,
            'retreatant_rules' => $this->retreatant_rules,
            'note' => $this->note,
            'schedule_content' => $this->schedule_content,
            'prohibited_items' => $this->prohibited_items,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
            'updated_by' => $this->updated_by,
        ];
    }
}
