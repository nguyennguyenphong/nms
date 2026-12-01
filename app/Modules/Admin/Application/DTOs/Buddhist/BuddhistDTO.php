<?php

namespace App\Modules\Admin\Application\DTOs\Buddhist;

use Carbon\Carbon;

/** Data transfer object for Buddhist operations. */
class BuddhistDTO
{
    public function __construct(
        public readonly ?int $user_id,
        public readonly ?string $dharma_name,
        public readonly string $full_name,
        public readonly ?Carbon $date_of_birth,
        public readonly ?string $gender,
        public readonly ?string $address,
        public readonly ?string $city,
        public readonly ?string $ward,
        public readonly ?Carbon $refuge_date,
        public readonly ?string $refuge_master,
        public readonly ?string $refuge_certificate_number,
        public readonly ?string $occupation,
        public readonly ?string $education_level,
        public readonly ?array $volunteer_skills,
        public readonly ?string $url_qualification,
        public readonly bool $member_status,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?int $id = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            user_id: isset($data['user_id']) ? (int) $data['user_id'] : null,
            dharma_name: $data['dharma_name'] ?? null,
            full_name: (string) $data['full_name'],
            date_of_birth: ! empty($data['date_of_birth']) ? Carbon::parse($data['date_of_birth']) : null,
            gender: $data['gender'] ?? null,
            address: $data['address'] ?? null,
            city: $data['city'] ?? null,
            ward: $data['ward'] ?? null,
            refuge_date: ! empty($data['refuge_date']) ? Carbon::parse($data['refuge_date']) : null,
            refuge_master: $data['refuge_master'] ?? null,
            refuge_certificate_number: $data['refuge_certificate_number'] ?? null,
            occupation: $data['occupation'] ?? null,
            education_level: $data['education_level'] ?? null,
            volunteer_skills: isset($data['volunteer_skills']) ? (array) $data['volunteer_skills'] : null,
            url_qualification: $data['url_qualification'] ?? null,
            member_status: filter_var($data['member_status'] ?? true, FILTER_VALIDATE_BOOLEAN),
            created_by: $userId,
            updated_by: $userId, operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        return new self(
            id: $id,
            user_id: isset($data['user_id']) ? (int) $data['user_id'] : null,
            dharma_name: $data['dharma_name'] ?? null,
            full_name: (string) $data['full_name'],
            date_of_birth: ! empty($data['date_of_birth']) ? Carbon::parse($data['date_of_birth']) : null,
            gender: $data['gender'] ?? null,
            address: $data['address'] ?? null,
            city: $data['city'] ?? null,
            ward: $data['ward'] ?? null,
            refuge_date: ! empty($data['refuge_date']) ? Carbon::parse($data['refuge_date']) : null,
            refuge_master: $data['refuge_master'] ?? null,
            refuge_certificate_number: $data['refuge_certificate_number'] ?? null,
            occupation: $data['occupation'] ?? null,
            education_level: $data['education_level'] ?? null,
            volunteer_skills: isset($data['volunteer_skills']) ? (array) $data['volunteer_skills'] : null,
            url_qualification: $data['url_qualification'] ?? null,
            member_status: filter_var($data['member_status'] ?? true, FILTER_VALIDATE_BOOLEAN),
            updated_by: $userId, operation: 'update');
    }
}
