<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class Buddhist
{
    private int $id;

    private ?int $user_id;

    private ?string $dharma_name;

    private string $full_name;

    private ?Carbon $date_of_birth;

    private ?string $gender;

    private ?string $address;

    private ?string $city;

    private ?string $ward;

    private ?Carbon $refuge_date;

    private ?string $refuge_master;

    private ?string $refuge_certificate_number;

    private ?string $occupation;

    private ?string $education_level;

    private ?array $volunteer_skills;

    private ?string $url_qualification;

    private bool $member_status;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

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
        $this->user_id = $user_id;
        $this->dharma_name = $dharma_name;
        $this->full_name = $full_name;
        $this->date_of_birth = $date_of_birth;
        $this->gender = $gender;
        $this->address = $address;
        $this->city = $city;
        $this->ward = $ward;
        $this->refuge_date = $refuge_date;
        $this->refuge_master = $refuge_master;
        $this->refuge_certificate_number = $refuge_certificate_number;
        $this->occupation = $occupation;
        $this->education_level = $education_level;
        $this->volunteer_skills = $volunteer_skills;
        $this->url_qualification = $url_qualification;
        $this->member_status = $member_status;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
    }

    private static function validateBusinessLogic(string $full_name): void
    {
        if (empty(trim($full_name))) {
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

    public function getId(): int
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getDharmaName(): ?string
    {
        return $this->dharma_name;
    }

    public function getFullName(): string
    {
        return $this->full_name;
    }

    public function getDateOfBirth(): ?Carbon
    {
        return $this->date_of_birth;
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
        return $this->refuge_date;
    }

    public function getRefugeMaster(): ?string
    {
        return $this->refuge_master;
    }

    public function getRefugeCertificateNumber(): ?string
    {
        return $this->refuge_certificate_number;
    }

    public function getOccupation(): ?string
    {
        return $this->occupation;
    }

    public function getEducationLevel(): ?string
    {
        return $this->education_level;
    }

    public function getVolunteerSkills(): ?array
    {
        return $this->volunteer_skills;
    }

    public function getUrlQualification(): ?string
    {
        return $this->url_qualification;
    }

    public function getMemberStatus(): bool
    {
        return $this->member_status;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }
}
