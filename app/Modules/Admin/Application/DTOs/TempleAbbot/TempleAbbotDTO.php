<?php

namespace App\Modules\Admin\Application\DTOs\TempleAbbot;

/** Data transfer object for TempleAbbot operations. */
class TempleAbbotDTO
{
    public function __construct(
        public readonly string $dharma_name,
        public readonly string $full_name,
        public readonly int $date_of_birth,
        public readonly ?int $date_of_death,
        public readonly ?string $tenure,
        public readonly ?string $achievements,
        public readonly ?string $note,
        public readonly ?string $education,
        public readonly int $status,
        public readonly int|bool $is_published,
        public readonly ?string $avatar,
        public readonly ?int $display_order,
        public readonly ?int $updated_by,
        public readonly ?string $han_nom_name = null,
        public readonly ?int $ordination_year = null,
        public readonly ?int $tenure_start_year = null,
        public readonly ?int $tenure_end_year = null,
        public readonly ?int $is_current = null,
        public readonly ?string $lineage_sect = null,
        public readonly ?string $teacher_name = null,
        public readonly ?int $monastic_id = null,
        public readonly ?string $home_town = null,
        public readonly ?int $created_by = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?string $code = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            dharma_name: (string) $data['dharma_name'],
            han_nom_name: $data['han_nom_name'] ?? null,
            full_name: (string) $data['full_name'],
            date_of_birth: (int) $data['date_of_birth'],
            date_of_death: ! empty($data['date_of_death']) ? (int) $data['date_of_death'] : null,
            ordination_year: ! empty($data['ordination_year']) ? (int) $data['ordination_year'] : null,
            tenure: $data['tenure'] ?? null,
            tenure_start_year: ! empty($data['tenure_start_year']) ? (int) $data['tenure_start_year'] : null,
            tenure_end_year: ! empty($data['tenure_end_year']) ? (int) $data['tenure_end_year'] : null,
            is_current: ! empty($data['is_current']) ? (int) $data['is_current'] : 0,
            achievements: $data['achievements'] ?? null,
            note: $data['note'] ?? null,
            education: $data['education'] ?? null,
            lineage_sect: $data['lineage_sect'] ?? null,
            teacher_name: $data['teacher_name'] ?? null,
            monastic_id: ! empty($data['monastic_id']) ? (int) $data['monastic_id'] : null,
            home_town: $data['home_town'] ?? null,
            status: isset($data['status']) ? (int) $data['status'] : 1,
            is_published: isset($data['is_published']) ? (int) $data['is_published'] : 1,
            avatar: $data['avatar'] ?? null,
            display_order: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            created_by: $userId,
            updated_by: $userId,
            operation: 'create');
    }

    /** Build the DTO for the read workflow. */
    public static function fromRecord(array $data, ?int $userId): self
    {
        return new self(
            dharma_name: (string) $data['dharma_name'],
            full_name: (string) $data['full_name'],
            date_of_birth: (int) $data['date_of_birth'],
            date_of_death: isset($data['date_of_death']) ? (int) $data['date_of_death'] : null,
            tenure: (string) $data['tenure'],
            achievements: (string) $data['achievements'],
            note: $data['note'] ?? null,
            education: (string) $data['education'],
            status: (int) $data['status'],
            is_published: (int) $data['is_published'],
            avatar: $data['avatar'] ?? null,
            display_order: (int) $data['display_order'],
            created_at: $data['created_at'] ?? null,
            updated_at: $data['updated_at'] ?? null,
            created_by: $userId,
            updated_by: $userId,
            operation: 'read');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, string $code, ?int $userId): self
    {
        return new self(
            code: $code,
            dharma_name: (string) $data['dharma_name'],
            han_nom_name: $data['han_nom_name'] ?? null,
            full_name: (string) $data['full_name'],
            date_of_birth: (int) $data['date_of_birth'],
            date_of_death: ! empty($data['date_of_death']) ? (int) $data['date_of_death'] : null,
            ordination_year: ! empty($data['ordination_year']) ? (int) $data['ordination_year'] : null,
            tenure: $data['tenure'] ?? null,
            tenure_start_year: ! empty($data['tenure_start_year']) ? (int) $data['tenure_start_year'] : null,
            tenure_end_year: ! empty($data['tenure_end_year']) ? (int) $data['tenure_end_year'] : null,
            is_current: ! empty($data['is_current']) ? (int) $data['is_current'] : 0,
            achievements: $data['achievements'] ?? null,
            note: $data['note'] ?? null,
            education: $data['education'] ?? null,
            lineage_sect: $data['lineage_sect'] ?? null,
            teacher_name: $data['teacher_name'] ?? null,
            monastic_id: ! empty($data['monastic_id']) ? (int) $data['monastic_id'] : null,
            home_town: $data['home_town'] ?? null,
            status: isset($data['status']) ? (int) $data['status'] : 1,
            is_published: isset($data['is_published']) ? (int) $data['is_published'] : 1,
            avatar: $data['avatar'] ?? null,
            display_order: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            version: (int) ($data['version'] ?? 1),
            updated_by: $userId,
            operation: 'update');
    }

    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'read' => $this->toReadArray(),
            default => $this->toCreateArray(),
        };
    }

    private function toCreateArray(): array
    {
        return [
            'dharma_name' => $this->dharma_name,
            'han_nom_name' => $this->han_nom_name,
            'full_name' => $this->full_name,
            'date_of_birth' => $this->date_of_birth,
            'date_of_death' => $this->date_of_death,
            'ordination_year' => $this->ordination_year,
            'tenure' => $this->tenure,
            'tenure_start_year' => $this->tenure_start_year,
            'tenure_end_year' => $this->tenure_end_year,
            'is_current' => $this->is_current,
            'achievements' => $this->achievements,
            'note' => $this->note,
            'education' => $this->education,
            'lineage_sect' => $this->lineage_sect,
            'teacher_name' => $this->teacher_name,
            'monastic_id' => $this->monastic_id,
            'home_town' => $this->home_town,
            'status' => $this->status,
            'is_published' => $this->is_published,
            'avatar' => $this->avatar,
            'display_order' => $this->display_order,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }

    private function toReadArray(): array
    {
        return [
            'dharma_name' => $this->dharma_name,
            'full_name' => $this->full_name,
            'date_of_birth' => $this->date_of_birth,
            'date_of_death' => $this->date_of_death,
            'tenure' => $this->tenure,
            'achievements' => $this->achievements,
            'note' => $this->note,
            'education' => $this->education,
            'status' => $this->status,
            'is_published' => $this->is_published,
            'avatar' => $this->avatar,
            'display_order' => $this->display_order,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }
}
