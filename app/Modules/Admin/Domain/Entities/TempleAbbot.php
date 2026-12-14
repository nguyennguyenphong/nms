<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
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
        string $dharma_name,
        ?string $han_nom_name,
        string $full_name,
        ?int $date_of_birth,
        ?int $date_of_death,
        ?int $ordination_year,
        string $tenure,
        ?int $tenure_start_year,
        ?int $tenure_end_year,
        bool $is_current,
        ?string $achievements,
        ?string $note,
        ?string $education,
        ?string $lineage_sect,
        ?string $teacher_name,
        ?int $monastic_id,
        ?string $home_town,
        bool $is_published,
        bool $status,
        ?string $avatar,
        int $display_order,
        int $version,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name,
        ?string $updated_name,
    ) {
        $this->id = $id;
        $this->dharmaName = $dharma_name;
        $this->hanNomName = $han_nom_name;
        $this->fullName = $full_name;
        $this->dateOfBirth = $date_of_birth;
        $this->dateOfDeath = $date_of_death;
        $this->ordinationYear = $ordination_year;
        $this->tenure = $tenure;
        $this->tenureStartYear = $tenure_start_year;
        $this->tenureEndYear = $tenure_end_year;
        $this->isCurrent = $is_current;
        $this->achievements = $achievements;
        $this->note = $note;
        $this->education = $education;
        $this->lineageSect = $lineage_sect;
        $this->teacherName = $teacher_name;
        $this->monasticId = $monastic_id;
        $this->homeTown = $home_town;
        $this->isPublished = $is_published;
        $this->status = $status;
        $this->avatar = $avatar;
        $this->displayOrder = $display_order;
        $this->version = $version;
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

    private static function validateBusinessLogic(
        string $dharma_name,
        string $full_name,
        ?int $date_of_birth,
        ?int $date_of_death,
        ?int $ordination_year,
        ?int $tenure_start_year,
        ?int $tenure_end_year,
        int $display_order
    ): void {
        if (strlen(trim($dharma_name)) < 2) {
            throw new BusinessException('Pháp danh quá ngắn');
        }
        if (strlen(trim($full_name)) < 2) {
            throw new BusinessException('Họ và tên quá ngắn');
        }
        if ($date_of_birth !== null && $date_of_birth < 0) {
            throw new BusinessException('Năm sinh phải lớn hơn 0');
        }
        if ($date_of_death !== null && $date_of_death < 0) {
            throw new BusinessException('Năm viên tịch phải lớn hơn 0');
        }
        if ($ordination_year !== null && $ordination_year < 0) {
            throw new BusinessException('Năm thọ giới phải lớn hơn 0');
        }
        if ($display_order < 0) {
            throw new BusinessException('Sắp xếp phải lớn hơn hoặc bằng 0');
        }

        // Domain validation rules for dates timeline
        if ($ordination_year !== null && $date_of_birth !== null && $ordination_year < $date_of_birth) {
            throw new BusinessException('Năm thọ giới (xuất gia) không thể nhỏ hơn năm sinh');
        }
        if ($date_of_death !== null && $date_of_birth !== null && $date_of_death < $date_of_birth) {
            throw new BusinessException('Năm viên tịch không thể nhỏ hơn năm sinh');
        }
        if ($date_of_death !== null && $ordination_year !== null && $date_of_death < $ordination_year) {
            throw new BusinessException('Năm viên tịch không thể nhỏ hơn năm thọ giới (xuất gia)');
        }
        if ($tenure_start_year !== null && $date_of_birth !== null && $tenure_start_year < $date_of_birth) {
            throw new BusinessException('Năm bắt đầu nhiệm kỳ không thể nhỏ hơn năm sinh');
        }
        if ($tenure_start_year !== null && $tenure_end_year !== null && $tenure_end_year < $tenure_start_year) {
            throw new BusinessException('Năm kết thúc nhiệm kỳ không thể nhỏ hơn năm bắt đầu nhiệm kỳ');
        }
    }

    public static function create(
        string $dharma_name,
        ?string $han_nom_name,
        string $full_name,
        ?int $date_of_birth,
        ?int $date_of_death,
        ?int $ordination_year,
        ?string $tenure,
        ?int $tenure_start_year,
        ?int $tenure_end_year,
        bool $is_current,
        ?string $achievements,
        ?string $note,
        ?string $education,
        ?string $lineage_sect,
        ?string $teacher_name,
        ?int $monastic_id,
        ?string $home_town,
        bool $is_published,
        bool $status,
        ?string $avatar,
        int $display_order,
        ?int $created_by,
        ?int $updated_by
    ): self {
        self::validateBusinessLogic(
            $dharma_name, $full_name, $date_of_birth,
            $date_of_death, $ordination_year,
            $tenure_start_year, $tenure_end_year, $display_order
        );

        return new self(
            id: 0,
            dharma_name: $dharma_name,
            han_nom_name: $han_nom_name,
            full_name: $full_name,
            date_of_birth: $date_of_birth,
            date_of_death: $date_of_death,
            ordination_year: $ordination_year,
            tenure: (string) ($tenure ?? ''),
            tenure_start_year: $tenure_start_year,
            tenure_end_year: $tenure_end_year,
            is_current: $is_current,
            achievements: $achievements,
            note: $note,
            education: $education,
            lineage_sect: $lineage_sect,
            teacher_name: $teacher_name,
            monastic_id: $monastic_id,
            home_town: $home_town,
            is_published: $is_published,
            status: $status,
            avatar: $avatar,
            display_order: $display_order,
            version: 1,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by,
            created_name: null,
            updated_name: null,
        );
    }

    public static function update(
        int $id,
        string $dharma_name,
        ?string $han_nom_name,
        string $full_name,
        ?int $date_of_birth,
        ?int $date_of_death,
        ?int $ordination_year,
        ?string $tenure,
        ?int $tenure_start_year,
        ?int $tenure_end_year,
        bool $is_current,
        ?string $achievements,
        ?string $note,
        ?string $education,
        ?string $lineage_sect,
        ?string $teacher_name,
        ?int $monastic_id,
        ?string $home_town,
        bool $is_published,
        bool $status,
        ?string $avatar,
        int $display_order,
        int $version,
        ?int $updated_by
    ): self {
        self::validateBusinessLogic(
            $dharma_name, $full_name, $date_of_birth,
            $date_of_death, $ordination_year,
            $tenure_start_year, $tenure_end_year, $display_order
        );

        return new self(
            id: $id,
            dharma_name: $dharma_name,
            han_nom_name: $han_nom_name,
            full_name: $full_name,
            date_of_birth: $date_of_birth,
            date_of_death: $date_of_death,
            ordination_year: $ordination_year,
            tenure: (string) ($tenure ?? ''),
            tenure_start_year: $tenure_start_year,
            tenure_end_year: $tenure_end_year,
            is_current: $is_current,
            achievements: $achievements,
            note: $note,
            education: $education,
            lineage_sect: $lineage_sect,
            teacher_name: $teacher_name,
            monastic_id: $monastic_id,
            home_town: $home_town,
            is_published: $is_published,
            status: $status,
            avatar: $avatar,
            display_order: $display_order,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by,
            created_name: null,
            updated_name: null,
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
            dharma_name: (string) ($attributes['dharma_name'] ?? ''),
            han_nom_name: self::normalizeNullableString($attributes['han_nom_name'] ?? null),
            full_name: (string) ($attributes['full_name'] ?? ''),
            date_of_birth: self::parseNullableInt($attributes['date_of_birth'] ?? null),
            date_of_death: self::parseNullableInt($attributes['date_of_death'] ?? null),
            ordination_year: self::parseNullableInt($attributes['ordination_year'] ?? null),
            tenure: (string) ($attributes['tenure'] ?? ''),
            tenure_start_year: self::parseNullableInt($attributes['tenure_start_year'] ?? null),
            tenure_end_year: self::parseNullableInt($attributes['tenure_end_year'] ?? null),
            is_current: (bool) ($attributes['is_current'] ?? false),
            achievements: self::normalizeNullableString($attributes['achievements'] ?? null),
            note: self::normalizeNullableString($attributes['note'] ?? null),
            education: self::normalizeNullableString($attributes['education'] ?? null),
            lineage_sect: self::normalizeNullableString($attributes['lineage_sect'] ?? null),
            teacher_name: self::normalizeNullableString($attributes['teacher_name'] ?? null),
            monastic_id: self::parseNullableInt($attributes['monastic_id'] ?? null),
            home_town: self::normalizeNullableString($attributes['home_town'] ?? null),
            is_published: (bool) ($attributes['is_published'] ?? false),
            status: (bool) ($attributes['status'] ?? false),
            avatar: self::normalizeNullableString($attributes['avatar'] ?? null),
            display_order: (int) ($attributes['display_order'] ?? 0),
            version: (int) ($attributes['version'] ?? 1),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
        return $this->audit->getDeletedAt()?->format('d-m-Y H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->audit->getCreatedAt()?->format('d-m-Y H:i:s');
    }

    public function getUpdatedAt(): ?string
    {
        return $this->audit->getUpdatedAt()?->format('d-m-Y H:i:s');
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
