<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Buddhist;

use App\Modules\Admin\Domain\Entities\Buddhist as BuddhistEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class BuddhistViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $userId,
        public readonly ?string $dharmaName,
        public readonly string $fullName,
        public readonly ?string $dateOfBirth,
        public readonly ?string $gender,
        public readonly ?string $address,
        public readonly ?string $city,
        public readonly ?string $ward,
        public readonly ?string $refugeDate,
        public readonly ?string $refugeMaster,
        public readonly ?string $refugeCertificateNumber,
        public readonly ?string $occupation,
        public readonly ?string $educationLevel,
        public readonly ?array $volunteerSkills,
        public readonly ?string $urlQualification,
        public readonly bool $memberStatus,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(BuddhistEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            userId: $entity->getUserId(),
            dharmaName: $entity->getDharmaName(),
            fullName: $entity->getFullName(),
            dateOfBirth: $entity->getDateOfBirth()?->toDateTimeString(),
            gender: $entity->getGender(),
            address: $entity->getAddress(),
            city: $entity->getCity(),
            ward: $entity->getWard(),
            refugeDate: $entity->getRefugeDate()?->toDateTimeString(),
            refugeMaster: $entity->getRefugeMaster(),
            refugeCertificateNumber: $entity->getRefugeCertificateNumber(),
            occupation: $entity->getOccupation(),
            educationLevel: $entity->getEducationLevel(),
            volunteerSkills: $entity->getVolunteerSkills(),
            urlQualification: $entity->getUrlQualification(),
            memberStatus: $entity->getMemberStatus(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'dharma_name' => $this->dharmaName,
            'full_name' => $this->fullName,
            'date_of_birth' => $this->dateOfBirth,
            'gender' => $this->gender,
            'address' => $this->address,
            'city' => $this->city,
            'ward' => $this->ward,
            'refuge_date' => $this->refugeDate,
            'refuge_master' => $this->refugeMaster,
            'refuge_certificate_number' => $this->refugeCertificateNumber,
            'occupation' => $this->occupation,
            'education_level' => $this->educationLevel,
            'volunteer_skills' => $this->volunteerSkills,
            'url_qualification' => $this->urlQualification,
            'member_status' => $this->memberStatus,
            'deleted_at' => $this->deletedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
