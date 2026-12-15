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

    private bool $hasTakenRefuge;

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
        ?int $userId,
        ?string $dharmaName,
        string $fullName,
        ?Carbon $dateOfBirth,
        ?string $gender,
        ?string $address,
        ?string $city,
        ?string $ward,
        bool $hasTakenRefuge,
        ?Carbon $refugeDate,
        ?string $refugeMaster,
        ?string $refugeCertificateNumber,
        ?string $occupation,
        ?string $educationLevel,
        ?array $volunteerSkills,
        ?string $urlQualification,
        bool $memberStatus,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->dharmaName = $dharmaName;
        $this->fullName = $fullName;
        $this->dateOfBirth = $dateOfBirth;
        $this->gender = $gender;
        $this->address = $address;
        $this->city = $city;
        $this->ward = $ward;
        $this->hasTakenRefuge = $hasTakenRefuge;
        $this->refugeDate = $refugeDate;
        $this->refugeMaster = $refugeMaster;
        $this->refugeCertificateNumber = $refugeCertificateNumber;
        $this->occupation = $occupation;
        $this->educationLevel = $educationLevel;
        $this->volunteerSkills = $volunteerSkills;
        $this->urlQualification = $urlQualification;
        $this->memberStatus = $memberStatus;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    private static function validateBusinessLogic(string $fullName): void
    {
        if (empty(trim($fullName))) {
            throw new BusinessException('Họ và tên phật tử không được để trống');
        }
    }

    public static function create(
        ?int $userId,
        ?string $dharmaName,
        string $fullName,
        ?Carbon $dateOfBirth,
        ?string $gender,
        ?string $address,
        ?string $city,
        ?string $ward,
        bool $hasTakenRefuge,
        ?Carbon $refugeDate,
        ?string $refugeMaster,
        ?string $refugeCertificateNumber,
        ?string $occupation,
        ?string $educationLevel,
        ?array $volunteerSkills,
        ?string $urlQualification,
        bool $memberStatus,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        self::validateBusinessLogic($fullName);

        return new self(
            id: 0,
            userId: $userId,
            dharmaName: $dharmaName,
            fullName: $fullName,
            dateOfBirth: $dateOfBirth,
            gender: $gender,
            address: $address,
            city: $city,
            ward: $ward,
            hasTakenRefuge: $hasTakenRefuge,
            refugeDate: $refugeDate,
            refugeMaster: $refugeMaster,
            refugeCertificateNumber: $refugeCertificateNumber,
            occupation: $occupation,
            educationLevel: $educationLevel,
            volunteerSkills: $volunteerSkills,
            urlQualification: $urlQualification,
            memberStatus: $memberStatus,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: $createdBy,
            updatedBy: $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $userId,
        ?string $dharmaName,
        string $fullName,
        ?Carbon $dateOfBirth,
        ?string $gender,
        ?string $address,
        ?string $city,
        ?string $ward,
        bool $hasTakenRefuge,
        ?Carbon $refugeDate,
        ?string $refugeMaster,
        ?string $refugeCertificateNumber,
        ?string $occupation,
        ?string $educationLevel,
        ?array $volunteerSkills,
        ?string $urlQualification,
        bool $memberStatus,
        ?int $updatedBy
    ): self {
        self::validateBusinessLogic($fullName);

        return new self(
            id: $id,
            userId: $userId,
            dharmaName: $dharmaName,
            fullName: $fullName,
            dateOfBirth: $dateOfBirth,
            gender: $gender,
            address: $address,
            city: $city,
            ward: $ward,
            hasTakenRefuge: $hasTakenRefuge,
            refugeDate: $refugeDate,
            refugeMaster: $refugeMaster,
            refugeCertificateNumber: $refugeCertificateNumber,
            occupation: $occupation,
            educationLevel: $educationLevel,
            volunteerSkills: $volunteerSkills,
            urlQualification: $urlQualification,
            memberStatus: $memberStatus,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: null,
            updatedBy: $updatedBy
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
            userId: self::parseNullableInt($attributes['user_id'] ?? null),
            dharmaName: self::normalizeNullableString($attributes['dharma_name'] ?? null),
            fullName: (string) ($attributes['full_name'] ?? ''),
            dateOfBirth: self::parseNullableCarbon($attributes['date_of_birth'] ?? null),
            gender: self::normalizeNullableString($attributes['gender'] ?? null),
            address: self::normalizeNullableString($attributes['address'] ?? null),
            city: self::normalizeNullableString($attributes['city'] ?? null),
            ward: self::normalizeNullableString($attributes['ward'] ?? null),
            hasTakenRefuge: (bool) ($attributes['has_taken_refuge'] ?? false),
            refugeDate: self::parseNullableCarbon($attributes['refuge_date'] ?? null),
            refugeMaster: self::normalizeNullableString($attributes['refuge_master'] ?? null),
            refugeCertificateNumber: self::normalizeNullableString($attributes['refuge_certificate_number'] ?? null),
            occupation: self::normalizeNullableString($attributes['occupation'] ?? null),
            educationLevel: self::normalizeNullableString($attributes['education_level'] ?? null),
            volunteerSkills: isset($attributes['volunteer_skills']) && is_array($attributes['volunteer_skills']) ? $attributes['volunteer_skills'] : null,
            urlQualification: self::normalizeNullableString($attributes['url_qualification'] ?? null),
            memberStatus: (bool) ($attributes['member_status'] ?? true),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
        );
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getHasTakenRefuge(): bool
    {
        return $this->hasTakenRefuge;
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
