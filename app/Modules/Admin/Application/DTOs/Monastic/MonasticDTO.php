<?php

namespace App\Modules\Admin\Application\DTOs\Monastic;

use Carbon\Carbon;

/** Data transfer object for Monastic operations. */
class MonasticDTO
{
    public function __construct(
        public readonly ?int $user_id,
        public readonly string $dharma_name,
        public readonly ?string $full_name,
        public readonly ?string $han_nom_name,
        public readonly ?string $lineage_sect,
        public readonly ?string $teacher_name,
        public readonly string $gender,
        public readonly ?string $role_at_temple,
        public readonly ?string $rank_title,
        public readonly ?string $avatar,
        public readonly int $display_order,
        public readonly bool $is_current,
        public readonly bool $is_published,
        public readonly bool $is_deceased,
        public readonly ?int $date_of_death,
        public readonly ?Carbon $ordination_date,
        public readonly ?Carbon $precept_date,
        public readonly ?string $education_level,
        public readonly ?string $biography,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create',
        public readonly bool $remove_avatar = false
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        $isDeceased = (int) ($data['is_deceased'] ?? false);

        return new self(
            user_id: ! empty($data['user_id']) ? (int) $data['user_id'] : null,
            dharma_name: trim((string) $data['dharma_name']),
            full_name: self::nullableTrim($data['full_name'] ?? null),
            han_nom_name: self::nullableTrim($data['han_nom_name'] ?? null),
            lineage_sect: self::nullableTrim($data['lineage_sect'] ?? null),
            teacher_name: self::nullableTrim($data['teacher_name'] ?? null),
            gender: (string) $data['gender'],
            role_at_temple: self::nullableTrim($data['role_at_temple'] ?? null),
            rank_title: self::nullableTrim($data['rank_title'] ?? null),
            avatar: $data['avatar'] ?? null,
            display_order: (int) ($data['display_order'] ?? 1),
            is_current: (int) ($data['is_current'] ?? true),
            is_published: (int) ($data['is_published'] ?? true),
            is_deceased: $isDeceased,
            date_of_death: $isDeceased === 1 && ! empty($data['date_of_death']) ? (int) $data['date_of_death'] : null,
            ordination_date: ! empty($data['ordination_date']) ? Carbon::parse($data['ordination_date']) : null,
            precept_date: ! empty($data['precept_date']) ? Carbon::parse($data['precept_date']) : null,
            education_level: self::nullableTrim($data['education_level'] ?? null),
            biography: self::nullableTrim($data['biography'] ?? null),
            created_by: $userId,
            updated_by: $userId,
            version: 1,
            operation: 'create'
        );
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        $isDeceased = (int) ($data['is_deceased'] ?? false);

        return new self(
            id: $id,
            user_id: ! empty($data['user_id']) ? (int) $data['user_id'] : null,
            dharma_name: trim((string) $data['dharma_name']),
            full_name: self::nullableTrim($data['full_name'] ?? null),
            han_nom_name: self::nullableTrim($data['han_nom_name'] ?? null),
            lineage_sect: self::nullableTrim($data['lineage_sect'] ?? null),
            teacher_name: self::nullableTrim($data['teacher_name'] ?? null),
            gender: (string) $data['gender'],
            role_at_temple: self::nullableTrim($data['role_at_temple'] ?? null),
            rank_title: self::nullableTrim($data['rank_title'] ?? null),
            avatar: $data['avatar'] ?? null,
            display_order: (int) ($data['display_order'] ?? 1),
            is_current: (int) ($data['is_current'] ?? true),
            is_published: (int) ($data['is_published'] ?? true),
            is_deceased: $isDeceased,
            date_of_death: $isDeceased === 1 && ! empty($data['date_of_death']) ? (int) $data['date_of_death'] : null,
            ordination_date: ! empty($data['ordination_date']) ? Carbon::parse($data['ordination_date']) : null,
            precept_date: ! empty($data['precept_date']) ? Carbon::parse($data['precept_date']) : null,
            education_level: self::nullableTrim($data['education_level'] ?? null),
            biography: self::nullableTrim($data['biography'] ?? null),
            updated_by: $userId,
            version: isset($data['version']) && $data['version'] !== '' ? (int) $data['version'] : null,
            operation: 'update',
            remove_avatar: filter_var($data['remove_avatar'] ?? false, FILTER_VALIDATE_BOOLEAN)
        );
    }

    private static function nullableTrim(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
