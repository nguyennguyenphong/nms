<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class Buddhist extends BaseEntity
{
    use HasAuditMetadata;

    private ?int $userId;

    private ?string $dharmaName;

    private string $fullName;

    private ?Carbon $dateOfBirth;

    private ?string $gender;

    private ?string $address;

    private ?string $city;

    private ?string $ward;

    private ?Carbon $refugeDate;

    private ?string $refugeMaster;

    private ?string $refugeCertificateNumber;

    private ?string $occupation;

    private ?string $educationLevel;

    private ?array $volunteerSkills;

    private ?string $urlQualification;

    private bool $memberStatus;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        ?int $user_id,
        ?string $dharma_name,
        string $full_name,
        ?Carbon $date_of_birth,
        ?string $gender,
        ?string $address,
        ?string $city,
        ?string $ward,
        ?Carbon $refuge_date,
        ?string $refuge_master,
        ?string $refuge_certificate_number,
        ?string $occupation,
        ?string $education_level,
        ?array $volunteer_skills,
        ?string $url_qualification,
        bool $member_status,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null
    ) {
        $this->id = $id;
        $this->userId = $user_id;
        $this->dharmaName = $dharma_name;
        $this->fullName = $full_name;
        $this->dateOfBirth = $date_of_birth;
        $this->gender = $gender;
        $this->address = $address;
        $this->city = $city;
        $this->ward = $ward;
        $this->refugeDate = $refuge_date;
        $this->refugeMaster = $refuge_master;
        $this->refugeCertificateNumber = $refuge_certificate_number;
        $this->occupation = $occupation;
        $this->educationLevel = $education_level;
        $this->volunteerSkills = $volunteer_skills;
        $this->urlQualification = $url_qualification;
        $this->memberStatus = $member_status;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    private static function validateBusinessLogic(string $fullName): void
    {
        if (empty(trim($fullName))) {
            throw new BusinessException('Họ và tên phật tử không được để trống');
        }
    }

    public static function create(
        ?int $user_id,
        ?string $dharma_name,
        string $full_name,
        ?Carbon $date_of_birth,
        ?string $gender,
        ?string $address,
        ?string $city,
        ?string $ward,
        ?Carbon $refuge_date,
        ?string $refuge_master,
        ?string $refuge_certificate_number,
        ?string $occupation,
        ?string $education_level,
        ?array $volunteer_skills,
        ?string $url_qualification,
        bool $member_status,
        ?int $created_by,
        ?int $updated_by
    ): self {
        self::validateBusinessLogic($full_name);

        return new self(
            id: 0,
            user_id: $user_id,
            dharma_name: $dharma_name,
            full_name: $full_name,
            date_of_birth: $date_of_birth,
            gender: $gender,
            address: $address,
            city: $city,
            ward: $ward,
            refuge_date: $refuge_date,
            refuge_master: $refuge_master,
            refuge_certificate_number: $refuge_certificate_number,
            occupation: $occupation,
            education_level: $education_level,
            volunteer_skills: $volunteer_skills,
            url_qualification: $url_qualification,
            member_status: $member_status,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by
        );
    }

    public static function update(
        int $id,
        ?int $user_id,
        ?string $dharma_name,
        string $full_name,
        ?Carbon $date_of_birth,
        ?string $gender,
        ?string $address,
        ?string $city,
        ?string $ward,
        ?Carbon $refuge_date,
        ?string $refuge_master,
        ?string $refuge_certificate_number,
        ?string $occupation,
        ?string $education_level,
        ?array $volunteer_skills,
        ?string $url_qualification,
        bool $member_status,
        ?int $updated_by
    ): self {
        self::validateBusinessLogic($full_name);

        return new self(
            id: $id,
            user_id: $user_id,
            dharma_name: $dharma_name,
            full_name: $full_name,
            date_of_birth: $date_of_birth,
            gender: $gender,
            address: $address,
            city: $city,
            ward: $ward,
            refuge_date: $refuge_date,
            refuge_master: $refuge_master,
            refuge_certificate_number: $refuge_certificate_number,
            occupation: $occupation,
            education_level: $education_level,
            volunteer_skills: $volunteer_skills,
            url_qualification: $url_qualification,
            member_status: $member_status,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            user_id: self::parseNullableInt($attributes['user_id'] ?? null),
            dharma_name: self::normalizeNullableString($attributes['dharma_name'] ?? null),
            full_name: (string) ($attributes['full_name'] ?? ''),
            date_of_birth: self::parseNullableCarbon($attributes['date_of_birth'] ?? null),
            gender: self::normalizeNullableString($attributes['gender'] ?? null),
            address: self::normalizeNullableString($attributes['address'] ?? null),
            city: self::normalizeNullableString($attributes['city'] ?? null),
            ward: self::normalizeNullableString($attributes['ward'] ?? null),
            refuge_date: self::parseNullableCarbon($attributes['refuge_date'] ?? null),
            refuge_master: self::normalizeNullableString($attributes['refuge_master'] ?? null),
            refuge_certificate_number: self::normalizeNullableString($attributes['refuge_certificate_number'] ?? null),
            occupation: self::normalizeNullableString($attributes['occupation'] ?? null),
            education_level: self::normalizeNullableString($attributes['education_level'] ?? null),
            volunteer_skills: isset($attributes['volunteer_skills']) && is_array($attributes['volunteer_skills']) ? $attributes['volunteer_skills'] : null,
            url_qualification: self::normalizeNullableString($attributes['url_qualification'] ?? null),
            member_status: (bool) ($attributes['member_status'] ?? true),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
            updated_name: self::normalizeNullableString($attributes['updated_name'] ?? null),
        );
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getDharmaName(): ?string
    {
        return $this->dharmaName;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getDateOfBirth(): ?Carbon
    {
        return $this->dateOfBirth;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function getWard(): ?string
    {
        return $this->ward;
    }

    public function getRefugeDate(): ?Carbon
    {
        return $this->refugeDate;
    }

    public function getRefugeMaster(): ?string
    {
        return $this->refugeMaster;
    }

    public function getRefugeCertificateNumber(): ?string
    {
        return $this->refugeCertificateNumber;
    }

    public function getOccupation(): ?string
    {
        return $this->occupation;
    }

    public function getEducationLevel(): ?string
    {
        return $this->educationLevel;
    }

    public function getVolunteerSkills(): ?array
    {
        return $this->volunteerSkills;
    }

    public function getUrlQualification(): ?string
    {
        return $this->urlQualification;
    }

    public function getMemberStatus(): bool
    {
        return $this->memberStatus;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}
