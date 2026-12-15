<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\Buddhist;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;
use Carbon\Carbon;

/**
 * Data transfer object for Buddhist operations.
 */
class BuddhistDTO extends BaseDTO
{
    /**
     * @param  array<int|string, mixed>|null  $volunteerSkills
     */
    public function __construct(
        public readonly ?int $userId,
        public readonly ?string $dharmaName,
        public readonly string $fullName,
        public readonly ?Carbon $dateOfBirth,
        public readonly ?string $gender,
        public readonly ?string $address,
        public readonly ?string $city,
        public readonly ?string $ward,
        public readonly bool $hasTakenRefuge,
        public readonly ?Carbon $refugeDate,
        public readonly ?string $refugeMaster,
        public readonly ?string $refugeCertificateNumber,
        public readonly ?string $occupation,
        public readonly ?string $educationLevel,
        public readonly ?array $volunteerSkills,
        public readonly ?string $urlQualification,
        public readonly bool $memberStatus,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $id = null,
        private readonly string $operation = 'create'
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return self::fromArray($data, $userId, id: null, createdBy: $userId, operation: 'create');
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        return self::fromArray($data, $userId, id: $id, createdBy: null, operation: 'update');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function fromArray(
        array $data,
        ?int $userId,
        ?int $id,
        ?int $createdBy,
        string $operation,
    ): self {
        return new self(
            userId: self::parseNullableInt($data['user_id'] ?? null),
            dharmaName: self::normalizeNullableString($data['dharma_name'] ?? null),
            fullName: (string) $data['full_name'],
            dateOfBirth: ! empty($data['date_of_birth']) ? Carbon::parse($data['date_of_birth']) : null,
            gender: self::normalizeNullableString($data['gender'] ?? null),
            address: self::normalizeNullableString($data['address'] ?? null),
            city: self::normalizeNullableString($data['city'] ?? null),
            ward: self::normalizeNullableString($data['ward'] ?? null),
            hasTakenRefuge: filter_var($data['has_taken_refuge'] ?? false, FILTER_VALIDATE_BOOLEAN),
            refugeDate: ! empty($data['refuge_date']) ? Carbon::parse($data['refuge_date']) : null,
            refugeMaster: self::normalizeNullableString($data['refuge_master'] ?? null),
            refugeCertificateNumber: self::normalizeNullableString($data['refuge_certificate_number'] ?? null),
            occupation: self::normalizeNullableString($data['occupation'] ?? null),
            educationLevel: self::normalizeNullableString($data['education_level'] ?? null),
            volunteerSkills: isset($data['volunteer_skills']) ? (array) $data['volunteer_skills'] : null,
            urlQualification: self::normalizeNullableString($data['url_qualification'] ?? null),
            memberStatus: filter_var($data['member_status'] ?? true, FILTER_VALIDATE_BOOLEAN),
            updatedBy: $userId,
            createdBy: $createdBy,
            id: $id,
            operation: $operation,
        );
    }
}
