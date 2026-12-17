<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Helpers\DateTimeHelper;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a temple abbot.
 */
class TempleAbbot extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private string $dharmaName;

    private ?string $hanNomName;

    private string $fullName;

    private ?int $dateOfBirth;

    private ?int $dateOfDeath;

    private ?int $ordinationYear;

    private string $tenure;

    private ?int $tenureStartYear;

    private ?int $tenureEndYear;

    private bool $isCurrent;

    private ?string $achievements;

    private ?string $note;

    private ?string $education;

    private ?string $lineageSect;

    private ?string $teacherName;

    private ?int $monasticId;

    private ?string $homeTown;

    private bool $isPublished;

    private bool $status;

    private ?string $avatar;

    private int $displayOrder;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $dharmaName,
        ?string $hanNomName,
        string $fullName,
        ?int $dateOfBirth,
        ?int $dateOfDeath,
        ?int $ordinationYear,
        string $tenure,
        ?int $tenureStartYear,
        ?int $tenureEndYear,
        bool $isCurrent,
        ?string $achievements,
        ?string $note,
        ?string $education,
        ?string $lineageSect,
        ?string $teacherName,
        ?int $monasticId,
        ?string $homeTown,
        bool $isPublished,
        bool $status,
        ?string $avatar,
        int $displayOrder,
        int $version,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName,
        ?string $updatedName,
    ) {
        $this->id = $id;
        $this->dharmaName = $dharmaName;
        $this->hanNomName = $hanNomName;
        $this->fullName = $fullName;
        $this->dateOfBirth = $dateOfBirth;
        $this->dateOfDeath = $dateOfDeath;
        $this->ordinationYear = $ordinationYear;
        $this->tenure = $tenure;
        $this->tenureStartYear = $tenureStartYear;
        $this->tenureEndYear = $tenureEndYear;
        $this->isCurrent = $isCurrent;
        $this->achievements = $achievements;
        $this->note = $note;
        $this->education = $education;
        $this->lineageSect = $lineageSect;
        $this->teacherName = $teacherName;
        $this->monasticId = $monasticId;
        $this->homeTown = $homeTown;
        $this->isPublished = $isPublished;
        $this->status = $status;
        $this->avatar = $avatar;
        $this->displayOrder = $displayOrder;
        $this->version = $version;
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

    private static function validateBusinessLogic(
        string $dharmaName,
        string $fullName,
        ?int $dateOfBirth,
        ?int $dateOfDeath,
        ?int $ordinationYear,
        ?int $tenureStartYear,
        ?int $tenureEndYear,
        int $displayOrder
    ): void {
        if (strlen(trim($dharmaName)) < 2) {
            throw new BusinessException('Pháp danh quá ngắn');
        }
        if (strlen(trim($fullName)) < 2) {
            throw new BusinessException('Họ và tên quá ngắn');
        }
        if ($dateOfBirth !== null && $dateOfBirth < 0) {
            throw new BusinessException('Năm sinh phải lớn hơn 0');
        }
        if ($dateOfDeath !== null && $dateOfDeath < 0) {
            throw new BusinessException('Năm viên tịch phải lớn hơn 0');
        }
        if ($ordinationYear !== null && $ordinationYear < 0) {
            throw new BusinessException('Năm thọ giới phải lớn hơn 0');
        }
        if ($displayOrder < 0) {
            throw new BusinessException('Sắp xếp phải lớn hơn hoặc bằng 0');
        }

        // Domain validation rules for dates timeline
        if ($ordinationYear !== null && $dateOfBirth !== null && $ordinationYear < $dateOfBirth) {
            throw new BusinessException('Năm thọ giới (xuất gia) không thể nhỏ hơn năm sinh');
        }
        if ($dateOfDeath !== null && $dateOfBirth !== null && $dateOfDeath < $dateOfBirth) {
            throw new BusinessException('Năm viên tịch không thể nhỏ hơn năm sinh');
        }
        if ($dateOfDeath !== null && $ordinationYear !== null && $dateOfDeath < $ordinationYear) {
            throw new BusinessException('Năm viên tịch không thể nhỏ hơn năm thọ giới (xuất gia)');
        }
        if ($tenureStartYear !== null && $dateOfBirth !== null && $tenureStartYear < $dateOfBirth) {
            throw new BusinessException('Năm bắt đầu nhiệm kỳ không thể nhỏ hơn năm sinh');
        }
        if ($tenureStartYear !== null && $tenureEndYear !== null && $tenureEndYear < $tenureStartYear) {
            throw new BusinessException('Năm kết thúc nhiệm kỳ không thể nhỏ hơn năm bắt đầu nhiệm kỳ');
        }
    }

    public static function create(
        string $dharmaName,
        ?string $hanNomName,
        string $fullName,
        ?int $dateOfBirth,
        ?int $dateOfDeath,
        ?int $ordinationYear,
        ?string $tenure,
        ?int $tenureStartYear,
        ?int $tenureEndYear,
        bool $isCurrent,
        ?string $achievements,
        ?string $note,
        ?string $education,
        ?string $lineageSect,
        ?string $teacherName,
        ?int $monasticId,
        ?string $homeTown,
        bool $isPublished,
        bool $status,
        ?string $avatar,
        int $displayOrder,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        self::validateBusinessLogic(
            $dharmaName, $fullName, $dateOfBirth,
            $dateOfDeath, $ordinationYear,
            $tenureStartYear, $tenureEndYear, $displayOrder
        );

        return new self(
            id: 0,
            dharmaName: $dharmaName,
            hanNomName: $hanNomName,
            fullName: $fullName,
            dateOfBirth: $dateOfBirth,
            dateOfDeath: $dateOfDeath,
            ordinationYear: $ordinationYear,
            tenure: (string) ($tenure ?? ''),
            tenureStartYear: $tenureStartYear,
            tenureEndYear: $tenureEndYear,
            isCurrent: $isCurrent,
            achievements: $achievements,
            note: $note,
            education: $education,
            lineageSect: $lineageSect,
            teacherName: $teacherName,
            monasticId: $monasticId,
            homeTown: $homeTown,
            isPublished: $isPublished,
            status: $status,
            avatar: $avatar,
            displayOrder: $displayOrder,
            version: 1,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
            createdName: null,
            updatedName: null,
        );
    }

    public static function update(
        int $id,
        string $dharmaName,
        ?string $hanNomName,
        string $fullName,
        ?int $dateOfBirth,
        ?int $dateOfDeath,
        ?int $ordinationYear,
        ?string $tenure,
        ?int $tenureStartYear,
        ?int $tenureEndYear,
        bool $isCurrent,
        ?string $achievements,
        ?string $note,
        ?string $education,
        ?string $lineageSect,
        ?string $teacherName,
        ?int $monasticId,
        ?string $homeTown,
        bool $isPublished,
        bool $status,
        ?string $avatar,
        int $displayOrder,
        int $version,
        ?int $updatedBy
    ): self {
        self::validateBusinessLogic(
            $dharmaName, $fullName, $dateOfBirth,
            $dateOfDeath, $ordinationYear,
            $tenureStartYear, $tenureEndYear, $displayOrder
        );

        return new self(
            id: $id,
            dharmaName: $dharmaName,
            hanNomName: $hanNomName,
            fullName: $fullName,
            dateOfBirth: $dateOfBirth,
            dateOfDeath: $dateOfDeath,
            ordinationYear: $ordinationYear,
            tenure: (string) ($tenure ?? ''),
            tenureStartYear: $tenureStartYear,
            tenureEndYear: $tenureEndYear,
            isCurrent: $isCurrent,
            achievements: $achievements,
            note: $note,
            education: $education,
            lineageSect: $lineageSect,
            teacherName: $teacherName,
            monasticId: $monasticId,
            homeTown: $homeTown,
            isPublished: $isPublished,
            status: $status,
            avatar: $avatar,
            displayOrder: $displayOrder,
            version: $version,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: null,
            updatedBy: $updatedBy,
            createdName: null,
            updatedName: null,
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
            dharmaName: (string) ($attributes['dharma_name'] ?? ''),
            hanNomName: self::normalizeNullableString($attributes['han_nom_name'] ?? null),
            fullName: (string) ($attributes['full_name'] ?? ''),
            dateOfBirth: self::parseNullableInt($attributes['date_of_birth'] ?? null),
            dateOfDeath: self::parseNullableInt($attributes['date_of_death'] ?? null),
            ordinationYear: self::parseNullableInt($attributes['ordination_year'] ?? null),
            tenure: (string) ($attributes['tenure'] ?? ''),
            tenureStartYear: self::parseNullableInt($attributes['tenure_start_year'] ?? null),
            tenureEndYear: self::parseNullableInt($attributes['tenure_end_year'] ?? null),
            isCurrent: (bool) ($attributes['is_current'] ?? false),
            achievements: self::normalizeNullableString($attributes['achievements'] ?? null),
            note: self::normalizeNullableString($attributes['note'] ?? null),
            education: self::normalizeNullableString($attributes['education'] ?? null),
            lineageSect: self::normalizeNullableString($attributes['lineage_sect'] ?? null),
            teacherName: self::normalizeNullableString($attributes['teacher_name'] ?? null),
            monasticId: self::parseNullableInt($attributes['monastic_id'] ?? null),
            homeTown: self::normalizeNullableString($attributes['home_town'] ?? null),
            isPublished: (bool) ($attributes['is_published'] ?? false),
            status: (bool) ($attributes['status'] ?? false),
            avatar: self::normalizeNullableString($attributes['avatar'] ?? null),
            displayOrder: (int) ($attributes['display_order'] ?? 0),
            version: (int) ($attributes['version'] ?? 1),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getDharmaName(): string
    {
        return $this->dharmaName;
    }

    public function getHanNomName(): ?string
    {
        return $this->hanNomName;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getDateOfBirth(): ?int
    {
        return $this->dateOfBirth;
    }

    public function getDateOfDeath(): ?int
    {
        return $this->dateOfDeath;
    }

    public function getOrdinationYear(): ?int
    {
        return $this->ordinationYear;
    }

    public function getTenure(): string
    {
        return $this->tenure;
    }

    public function getTenureStartYear(): ?int
    {
        return $this->tenureStartYear;
    }

    public function getTenureEndYear(): ?int
    {
        return $this->tenureEndYear;
    }

    public function getIsCurrent(): bool
    {
        return $this->isCurrent;
    }

    public function getAchievements(): ?string
    {
        return $this->achievements;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function getEducation(): ?string
    {
        return $this->education;
    }

    public function getLineageSect(): ?string
    {
        return $this->lineageSect;
    }

    public function getTeacherName(): ?string
    {
        return $this->teacherName;
    }

    public function getMonasticId(): ?int
    {
        return $this->monasticId;
    }

    public function getHomeTown(): ?string
    {
        return $this->homeTown;
    }

    public function getIsPublished(): bool
    {
        return $this->isPublished;
    }

    public function getStatus(): bool
    {
        return $this->status;
    }

    public function getAvatarAbbot(): ?string
    {
        return $this->avatar;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
    }

    public function getDeletedAt(): ?string
    {
        return DateTimeHelper::formatNullableDateTime($this->audit->getDeletedAt());
    }

    public function getCreatedAt(): ?string
    {
        return DateTimeHelper::formatNullableDateTime($this->audit->getCreatedAt());
    }

    public function getUpdatedAt(): ?string
    {
        return DateTimeHelper::formatNullableDateTime($this->audit->getUpdatedAt());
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
        return $this->createdName ?? null;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName ?? null;
    }
}
