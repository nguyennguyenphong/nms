<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a monastic member.
 */
class Monastic extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private ?int $userId;

    private string $dharmaName;

    private ?string $fullName;

    private ?string $hanNomName;

    private ?string $lineageSect;

    private ?string $teacherName;

    private string $gender;

    private ?string $roleAtTemple;

    private ?string $rankTitle;

    private ?string $avatar;

    private int $displayOrder;

    private bool $isCurrent;

    private bool $isPublished;

    private bool $isDeceased;

    private ?int $dateOfDeath;

    private ?Carbon $ordinationDate;

    private ?Carbon $preceptDate;

    private ?string $educationLevel;

    private ?string $biography;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        ?int $user_id,
        string $dharma_name,
        ?string $full_name,
        ?string $han_nom_name,
        ?string $lineage_sect,
        ?string $teacher_name,
        string $gender,
        ?string $role_at_temple,
        ?string $rank_title,
        ?string $avatar,
        int $display_order,
        bool $is_current,
        bool $is_published,
        bool $is_deceased,
        ?int $date_of_death,
        ?Carbon $ordination_date,
        ?Carbon $precept_date,
        ?string $education_level,
        ?string $biography,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->userId = $user_id;
        $this->dharmaName = $dharma_name;
        $this->fullName = $full_name;
        $this->hanNomName = $han_nom_name;
        $this->lineageSect = $lineage_sect;
        $this->teacherName = $teacher_name;
        $this->gender = $gender;
        $this->roleAtTemple = $role_at_temple;
        $this->rankTitle = $rank_title;
        $this->avatar = $avatar;
        $this->displayOrder = $display_order;
        $this->isCurrent = $is_current;
        $this->isPublished = $is_published;
        $this->isDeceased = $is_deceased;
        $this->dateOfDeath = $date_of_death;
        $this->ordinationDate = $ordination_date;
        $this->preceptDate = $precept_date;
        $this->educationLevel = $education_level;
        $this->biography = $biography;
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

    /**
     * Validate monastic business rules.
     */
    private static function validateBusinessLogic(string $dharmaName): void
    {
        if (empty(trim($dharmaName))) {
            throw new BusinessException('Pháp danh tăng ni không được để trống');
        }
    }

    /**
     * Create a new monastic entity.
     */
    public static function create(
        ?int $user_id,
        string $dharma_name,
        ?string $full_name,
        ?string $han_nom_name,
        ?string $lineage_sect,
        ?string $teacher_name,
        string $gender,
        ?string $role_at_temple,
        ?string $rank_title,
        ?string $avatar,
        ?int $display_order,
        ?bool $is_current,
        ?bool $is_published,
        ?bool $is_deceased,
        ?int $date_of_death,
        ?Carbon $ordination_date,
        ?Carbon $precept_date,
        ?string $education_level,
        ?string $biography,
        ?int $created_by,
        ?int $updated_by,
        int $version = 1
    ): self {
        self::validateBusinessLogic($dharma_name);

        return new self(
            0,
            $user_id,
            $dharma_name,
            $full_name,
            $han_nom_name,
            $lineage_sect,
            $teacher_name,
            $gender,
            $role_at_temple,
            $rank_title,
            $avatar,
            (int) ($display_order ?? 0),
            (bool) ($is_current ?? true),
            (bool) ($is_published ?? false),
            (bool) ($is_deceased ?? false),
            $date_of_death,
            $ordination_date,
            $precept_date,
            $education_level,
            $biography,
            $version,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    /**
     * Update an existing monastic entity.
     */
    public static function update(
        int $id,
        ?int $user_id,
        string $dharma_name,
        ?string $full_name,
        ?string $han_nom_name,
        ?string $lineage_sect,
        ?string $teacher_name,
        string $gender,
        ?string $role_at_temple,
        ?string $rank_title,
        ?string $avatar,
        ?int $display_order,
        ?bool $is_current,
        ?bool $is_published,
        ?bool $is_deceased,
        ?int $date_of_death,
        ?Carbon $ordination_date,
        ?Carbon $precept_date,
        ?string $education_level,
        ?string $biography,
        ?int $updated_by,
        int $version = 1
    ): self {
        self::validateBusinessLogic($dharma_name);

        return new self(
            $id,
            $user_id,
            $dharma_name,
            $full_name,
            $han_nom_name,
            $lineage_sect,
            $teacher_name,
            $gender,
            $role_at_temple,
            $rank_title,
            $avatar,
            (int) ($display_order ?? 0),
            (bool) ($is_current ?? true),
            (bool) ($is_published ?? false),
            (bool) ($is_deceased ?? false),
            $date_of_death,
            $ordination_date,
            $precept_date,
            $education_level,
            $biography,
            $version,
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        $audit = AuditMetadata::fromArray($attributes);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            user_id: self::parseNullableInt($attributes['user_id'] ?? null),
            dharma_name: (string) ($attributes['dharma_name'] ?? ''),
            full_name: isset($attributes['full_name']) ? (string) $attributes['full_name'] : null,
            han_nom_name: isset($attributes['han_nom_name']) ? (string) $attributes['han_nom_name'] : null,
            lineage_sect: isset($attributes['lineage_sect']) ? (string) $attributes['lineage_sect'] : null,
            teacher_name: isset($attributes['teacher_name']) ? (string) $attributes['teacher_name'] : null,
            gender: (string) ($attributes['gender'] ?? ''),
            role_at_temple: isset($attributes['role_at_temple']) ? (string) $attributes['role_at_temple'] : null,
            rank_title: isset($attributes['rank_title']) ? (string) $attributes['rank_title'] : null,
            avatar: isset($attributes['avatar']) ? (string) $attributes['avatar'] : null,
            display_order: (int) ($attributes['display_order'] ?? 0),
            is_current: (bool) ($attributes['is_current'] ?? true),
            is_published: (bool) ($attributes['is_published'] ?? false),
            is_deceased: (bool) ($attributes['is_deceased'] ?? false),
            date_of_death: self::parseNullableInt($attributes['date_of_death'] ?? null),
            ordination_date: self::parseNullableCarbon($attributes['ordination_date'] ?? null),
            precept_date: self::parseNullableCarbon($attributes['precept_date'] ?? null),
            education_level: isset($attributes['education_level']) ? (string) $attributes['education_level'] : null,
            biography: isset($attributes['biography']) ? (string) $attributes['biography'] : null,
            version: (int) ($attributes['version'] ?? 1),
            deleted_at: $audit->getDeletedAt(),
            created_at: $audit->getCreatedAt(),
            updated_at: $audit->getUpdatedAt(),
            created_by: $audit->getCreatedBy(),
            updated_by: $audit->getUpdatedBy(),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getDharmaName(): string
    {
        return $this->dharmaName;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function getHanNomName(): ?string
    {
        return $this->hanNomName;
    }

    public function getLineageSect(): ?string
    {
        return $this->lineageSect;
    }

    public function getTeacherName(): ?string
    {
        return $this->teacherName;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

    public function getRoleAtTemple(): ?string
    {
        return $this->roleAtTemple;
    }

    public function getRankTitle(): ?string
    {
        return $this->rankTitle;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
    }

    public function getIsCurrent(): bool
    {
        return $this->isCurrent;
    }

    public function getIsPublished(): bool
    {
        return $this->isPublished;
    }

    public function getIsDeceased(): bool
    {
        return $this->isDeceased;
    }

    public function getDateOfDeath(): ?int
    {
        return $this->dateOfDeath;
    }

    public function getOrdinationDate(): ?Carbon
    {
        return $this->ordinationDate;
    }

    public function getPreceptDate(): ?Carbon
    {
        return $this->preceptDate;
    }

    public function getEducationLevel(): ?string
    {
        return $this->educationLevel;
    }

    public function getBiography(): ?string
    {
        return $this->biography;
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

    /**
     * Get the Buddhist name of the monastic.
     */
    public function getBuddhistName(): ?string
    {
        return $this->dharmaName;
    }

    /**
     * Get the display name of the monastic.
     */
    public function getName(): string
    {
        return $this->fullName ?? $this->dharmaName;
    }
}
