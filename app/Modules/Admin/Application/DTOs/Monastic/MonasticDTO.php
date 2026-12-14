<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\Monastic;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;
use Carbon\Carbon;

/**
 * Data transfer object for Monastic operations.
 */
class MonasticDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int $userId,
        public readonly string $dharmaName,
        public readonly ?string $fullName,
        public readonly ?string $hanNomName,
        public readonly ?string $lineageSect,
        public readonly ?string $teacherName,
        public readonly string $gender,
        public readonly ?string $roleAtTemple,
        public readonly ?string $rankTitle,
        public readonly ?string $avatar,
        public readonly int $displayOrder,
        public readonly bool $isCurrent,
        public readonly bool $isPublished,
        public readonly bool $isDeceased,
        public readonly ?int $dateOfDeath,
        public readonly ?Carbon $ordinationDate,
        public readonly ?Carbon $preceptDate,
        public readonly ?string $educationLevel,
        public readonly ?string $biography,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create',
        public readonly bool $removeAvatar = false
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return self::fromArray(
            data: $data,
            updatedBy: $userId,
            createdBy: $userId,
            id: null,
            version: 1,
            operation: 'create',
            removeAvatar: false
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        return self::fromArray(
            data: $data,
            updatedBy: $userId,
            createdBy: null,
            id: $id,
            version: self::parseNullableInt($data['version'] ?? null),
            operation: 'update',
            removeAvatar: self::parseBool($data['remove_avatar'] ?? null, false)
        );
    }

    /**
     * Build a MonasticDTO instance from a raw input array.
     *
     * @param  array<string, mixed>  $data
     */
    private static function fromArray(
        array $data,
        ?int $updatedBy,
        ?int $createdBy,
        ?int $id,
        ?int $version,
        string $operation,
        bool $removeAvatar
    ): self {
        $isDeceased = self::parseBool($data['is_deceased'] ?? null, false);

        return new self(
            userId: self::parsePositiveInt($data['user_id'] ?? null),
            dharmaName: trim((string) $data['dharma_name']),
            fullName: self::normalizeNullableString($data['full_name'] ?? null),
            hanNomName: self::normalizeNullableString($data['han_nom_name'] ?? null),
            lineageSect: self::normalizeNullableString($data['lineage_sect'] ?? null),
            teacherName: self::normalizeNullableString($data['teacher_name'] ?? null),
            gender: (string) $data['gender'],
            roleAtTemple: self::normalizeNullableString($data['role_at_temple'] ?? null),
            rankTitle: self::normalizeNullableString($data['rank_title'] ?? null),
            avatar: $data['avatar'] ?? null,
            displayOrder: (int) ($data['display_order'] ?? 1),
            isCurrent: self::parseBool($data['is_current'] ?? null, true),
            isPublished: self::parseBool($data['is_published'] ?? null, true),
            isDeceased: $isDeceased,
            dateOfDeath: $isDeceased ? self::parsePositiveInt($data['date_of_death'] ?? null) : null,
            ordinationDate: ! empty($data['ordination_date']) ? Carbon::parse($data['ordination_date']) : null,
            preceptDate: ! empty($data['precept_date']) ? Carbon::parse($data['precept_date']) : null,
            educationLevel: self::normalizeNullableString($data['education_level'] ?? null),
            biography: self::normalizeNullableString($data['biography'] ?? null),
            updatedBy: $updatedBy,
            createdBy: $createdBy,
            id: $id,
            version: $version,
            operation: $operation,
            removeAvatar: $removeAvatar
        );
    }
}
