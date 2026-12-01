<?php

namespace App\Modules\Admin\Presentation\ViewModels\Buddhist;

class BuddhistViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $user_id,
        public readonly ?string $dharma_name,
        public readonly string $full_name,
        public readonly ?string $date_of_birth,
        public readonly ?string $gender,
        public readonly ?string $address,
        public readonly ?string $city,
        public readonly ?string $ward,
        public readonly ?string $refuge_date,
        public readonly ?string $refuge_master,
        public readonly ?string $refuge_certificate_number,
        public readonly ?string $occupation,
        public readonly ?string $education_level,
        public readonly ?array $volunteer_skills,
        public readonly ?string $url_qualification,
        public readonly bool $member_status,
        public readonly ?string $deleted_at,
        public readonly string $created_at,
        public readonly string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            user_id: $entity->getUserId(),
            dharma_name: $entity->getDharmaName(),
            full_name: $entity->getFullName(),
            date_of_birth: $entity->getDateOfBirth()?->toDateTimeString(),
            gender: $entity->getGender(),
            address: $entity->getAddress(),
            city: $entity->getCity(),
            ward: $entity->getWard(),
            refuge_date: $entity->getRefugeDate()?->toDateTimeString(),
            refuge_master: $entity->getRefugeMaster(),
            refuge_certificate_number: $entity->getRefugeCertificateNumber(),
            occupation: $entity->getOccupation(),
            education_level: $entity->getEducationLevel(),
            volunteer_skills: $entity->getVolunteerSkills(),
            url_qualification: $entity->getUrlQualification(),
            member_status: $entity->getMemberStatus(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName()
        );
    }
}
