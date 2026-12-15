<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleAbbot;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/** Data transfer object for TempleAbbot operations. */
class TempleAbbotDTO extends BaseDTO
{
    public function __construct(
        public readonly string $dharmaName,
        public readonly string $fullName,
        public readonly int $dateOfBirth,
        public readonly ?int $dateOfDeath,
        public readonly string $tenure,
        public readonly ?string $achievements,
        public readonly ?string $note,
        public readonly ?string $education,
        public readonly bool $status,
        public readonly bool $isPublished,
        public readonly ?string $avatar,
        public readonly ?int $displayOrder,
        public readonly ?int $updatedBy,
        public readonly ?string $hanNomName = null,
        public readonly ?int $ordinationYear = null,
        public readonly ?int $tenureStartYear = null,
        public readonly ?int $tenureEndYear = null,
        public readonly bool $isCurrent = false,
        public readonly ?string $lineageSect = null,
        public readonly ?string $teacherName = null,
        public readonly ?int $monasticId = null,
        public readonly ?string $homeTown = null,
        public readonly ?int $createdBy = null,
        public readonly ?string $createdAt = null,
        public readonly ?string $updatedAt = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create',
        public readonly bool $removeAvatar = false,
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            dharmaName: (string) $data['dharma_name'],
            hanNomName: isset($data['han_nom_name']) ? (string) $data['han_nom_name'] : null,
            fullName: (string) $data['full_name'],
            dateOfBirth: (int) $data['date_of_birth'],
            dateOfDeath: self::parsePositiveInt($data['date_of_death'] ?? null),
            ordinationYear: self::parsePositiveInt($data['ordination_year'] ?? null),
            tenure: (string) ($data['tenure'] ?? ''),
            tenureStartYear: self::parsePositiveInt($data['tenure_start_year'] ?? null),
            tenureEndYear: self::parsePositiveInt($data['tenure_end_year'] ?? null),
            isCurrent: self::parseBool($data['is_current'] ?? null),
            achievements: isset($data['achievements']) ? (string) $data['achievements'] : null,
            note: isset($data['note']) ? (string) $data['note'] : null,
            education: isset($data['education']) ? (string) $data['education'] : null,
            lineageSect: isset($data['lineage_sect']) ? (string) $data['lineage_sect'] : null,
            teacherName: isset($data['teacher_name']) ? (string) $data['teacher_name'] : null,
            monasticId: self::parsePositiveInt($data['monastic_id'] ?? null),
            homeTown: isset($data['home_town']) ? (string) $data['home_town'] : null,
            status: self::parseBool($data['status'] ?? null, true),
            isPublished: self::parseBool($data['is_published'] ?? null, true),
            avatar: isset($data['avatar']) ? (string) $data['avatar'] : null,
            displayOrder: self::parsePositiveInt($data['display_order'] ?? null),
            createdBy: $userId,
            updatedBy: $userId,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the read workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromRecord(array $data, ?int $userId): self
    {
        return new self(
            dharmaName: (string) $data['dharma_name'],
            fullName: (string) $data['full_name'],
            dateOfBirth: (int) $data['date_of_birth'],
            dateOfDeath: self::parseNullableInt($data['date_of_death'] ?? null),
            tenure: (string) ($data['tenure'] ?? ''),
            achievements: (string) $data['achievements'],
            note: isset($data['note']) ? (string) $data['note'] : null,
            education: (string) $data['education'],
            status: self::parseBool($data['status'] ?? null),
            isPublished: self::parseBool($data['is_published'] ?? null),
            avatar: isset($data['avatar']) ? (string) $data['avatar'] : null,
            displayOrder: (int) $data['display_order'],
            createdAt: isset($data['created_at']) ? (string) $data['created_at'] : null,
            updatedAt: isset($data['updated_at']) ? (string) $data['updated_at'] : null,
            createdBy: $userId,
            updatedBy: $userId,
            operation: 'read',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            dharmaName: (string) $data['dharma_name'],
            hanNomName: isset($data['han_nom_name']) ? (string) $data['han_nom_name'] : null,
            fullName: (string) $data['full_name'],
            dateOfBirth: (int) $data['date_of_birth'],
            dateOfDeath: self::parsePositiveInt($data['date_of_death'] ?? null),
            ordinationYear: self::parsePositiveInt($data['ordination_year'] ?? null),
            tenure: (string) ($data['tenure'] ?? ''),
            tenureStartYear: self::parsePositiveInt($data['tenure_start_year'] ?? null),
            tenureEndYear: self::parsePositiveInt($data['tenure_end_year'] ?? null),
            isCurrent: self::parseBool($data['is_current'] ?? null),
            achievements: isset($data['achievements']) ? (string) $data['achievements'] : null,
            note: isset($data['note']) ? (string) $data['note'] : null,
            education: isset($data['education']) ? (string) $data['education'] : null,
            lineageSect: isset($data['lineage_sect']) ? (string) $data['lineage_sect'] : null,
            teacherName: isset($data['teacher_name']) ? (string) $data['teacher_name'] : null,
            monasticId: self::parsePositiveInt($data['monastic_id'] ?? null),
            homeTown: isset($data['home_town']) ? (string) $data['home_town'] : null,
            status: self::parseBool($data['status'] ?? null, true),
            isPublished: self::parseBool($data['is_published'] ?? null, true),
            avatar: isset($data['avatar']) ? (string) $data['avatar'] : null,
            displayOrder: self::parsePositiveInt($data['display_order'] ?? null),
            version: (int) ($data['version'] ?? 1),
            updatedBy: $userId,
            operation: 'update',
            removeAvatar: self::parseBool($data['remove_avatar'] ?? null, false),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'read' => $this->toReadArray(),
            default => $this->toCreateArray(),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function toCreateArray(): array
    {
        return [
            'dharma_name' => $this->dharmaName,
            'han_nom_name' => $this->hanNomName,
            'full_name' => $this->fullName,
            'date_of_birth' => $this->dateOfBirth,
            'date_of_death' => $this->dateOfDeath,
            'ordination_year' => $this->ordinationYear,
            'tenure' => $this->tenure,
            'tenure_start_year' => $this->tenureStartYear,
            'tenure_end_year' => $this->tenureEndYear,
            'is_current' => $this->isCurrent,
            'achievements' => $this->achievements,
            'note' => $this->note,
            'education' => $this->education,
            'lineage_sect' => $this->lineageSect,
            'teacher_name' => $this->teacherName,
            'monastic_id' => $this->monasticId,
            'home_town' => $this->homeTown,
            'status' => $this->status,
            'is_published' => $this->isPublished,
            'avatar' => $this->avatar,
            'display_order' => $this->displayOrder,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function toReadArray(): array
    {
        return [
            'dharma_name' => $this->dharmaName,
            'full_name' => $this->fullName,
            'date_of_birth' => $this->dateOfBirth,
            'date_of_death' => $this->dateOfDeath,
            'tenure' => $this->tenure,
            'achievements' => $this->achievements,
            'note' => $this->note,
            'education' => $this->education,
            'status' => $this->status,
            'is_published' => $this->isPublished,
            'avatar' => $this->avatar,
            'display_order' => $this->displayOrder,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
        ];
    }
}
