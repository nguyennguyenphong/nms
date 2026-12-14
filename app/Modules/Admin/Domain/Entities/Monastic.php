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
        ?int $userId,
        string $dharmaName,
        ?string $fullName,
        ?string $hanNomName,
        ?string $lineageSect,
        ?string $teacherName,
        string $gender,
        ?string $roleAtTemple,
        ?string $rankTitle,
        ?string $avatar,
        int $displayOrder,
        bool $isCurrent,
        bool $isPublished,
        bool $isDeceased,
        ?int $dateOfDeath,
        ?Carbon $ordinationDate,
        ?Carbon $preceptDate,
        ?string $educationLevel,
        ?string $biography,
        int $version = 1,
        ?Carbon $deletedAt = null,
        ?Carbon $createdAt = null,
        ?Carbon $updatedAt = null,
        ?int $createdBy = null,
        ?int $updatedBy = null,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->dharmaName = $dharmaName;
        $this->fullName = $fullName;
        $this->hanNomName = $hanNomName;
        $this->lineageSect = $lineageSect;
        $this->teacherName = $teacherName;
        $this->gender = $gender;
        $this->roleAtTemple = $roleAtTemple;
        $this->rankTitle = $rankTitle;
        $this->avatar = $avatar;
        $this->displayOrder = $displayOrder;
        $this->isCurrent = $isCurrent;
        $this->isPublished = $isPublished;
        $this->isDeceased = $isDeceased;
        $this->dateOfDeath = $dateOfDeath;
        $this->ordinationDate = $ordinationDate;
        $this->preceptDate = $preceptDate;
        $this->educationLevel = $educationLevel;
        $this->biography = $biography;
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
        ?int $userId,
        string $dharmaName,
        ?string $fullName,
        ?string $hanNomName,
        ?string $lineageSect,
        ?string $teacherName,
        string $gender,
        ?string $roleAtTemple,
        ?string $rankTitle,
        ?string $avatar,
        ?int $displayOrder,
        ?bool $isCurrent,
        ?bool $isPublished,
        ?bool $isDeceased,
        ?int $dateOfDeath,
        ?Carbon $ordinationDate,
        ?Carbon $preceptDate,
        ?string $educationLevel,
        ?string $biography,
        ?int $createdBy,
        ?int $updatedBy,
        int $version = 1
    ): self {
        self::validateBusinessLogic($dharmaName);

        return new self(
            0,
            $userId,
            $dharmaName,
            $fullName,
            $hanNomName,
            $lineageSect,
            $teacherName,
            $gender,
            $roleAtTemple,
            $rankTitle,
            $avatar,
            (int) ($displayOrder ?? 0),
            (bool) ($isCurrent ?? true),
            (bool) ($isPublished ?? false),
            (bool) ($isDeceased ?? false),
            $dateOfDeath,
            $ordinationDate,
            $preceptDate,
            $educationLevel,
            $biography,
            $version,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    /**
     * Update an existing monastic entity.
     */
    public static function update(
        int $id,
        ?int $userId,
        string $dharmaName,
        ?string $fullName,
        ?string $hanNomName,
        ?string $lineageSect,
        ?string $teacherName,
        string $gender,
        ?string $roleAtTemple,
        ?string $rankTitle,
        ?string $avatar,
        ?int $displayOrder,
        ?bool $isCurrent,
        ?bool $isPublished,
        ?bool $isDeceased,
        ?int $dateOfDeath,
        ?Carbon $ordinationDate,
        ?Carbon $preceptDate,
        ?string $educationLevel,
        ?string $biography,
        ?int $updatedBy,
        int $version = 1
    ): self {
        self::validateBusinessLogic($dharmaName);

        return new self(
            $id,
            $userId,
            $dharmaName,
            $fullName,
            $hanNomName,
            $lineageSect,
            $teacherName,
            $gender,
            $roleAtTemple,
            $rankTitle,
            $avatar,
            (int) ($displayOrder ?? 0),
            (bool) ($isCurrent ?? true),
            (bool) ($isPublished ?? false),
            (bool) ($isDeceased ?? false),
            $dateOfDeath,
            $ordinationDate,
            $preceptDate,
            $educationLevel,
            $biography,
            $version,
            null,
            null,
            null,
            null,
            $updatedBy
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
            userId: self::parseNullableInt($attributes['user_id'] ?? null),
            dharmaName: (string) ($attributes['dharma_name'] ?? ''),
            fullName: isset($attributes['full_name']) ? (string) $attributes['full_name'] : null,
            hanNomName: isset($attributes['han_nom_name']) ? (string) $attributes['han_nom_name'] : null,
            lineageSect: isset($attributes['lineage_sect']) ? (string) $attributes['lineage_sect'] : null,
            teacherName: isset($attributes['teacher_name']) ? (string) $attributes['teacher_name'] : null,
            gender: (string) ($attributes['gender'] ?? ''),
            roleAtTemple: isset($attributes['role_at_temple']) ? (string) $attributes['role_at_temple'] : null,
            rankTitle: isset($attributes['rank_title']) ? (string) $attributes['rank_title'] : null,
            avatar: isset($attributes['avatar']) ? (string) $attributes['avatar'] : null,
            displayOrder: (int) ($attributes['display_order'] ?? 0),
            isCurrent: (bool) ($attributes['is_current'] ?? true),
            isPublished: (bool) ($attributes['is_published'] ?? false),
            isDeceased: (bool) ($attributes['is_deceased'] ?? false),
            dateOfDeath: self::parseNullableInt($attributes['date_of_death'] ?? null),
            ordinationDate: self::parseNullableCarbon($attributes['ordination_date'] ?? null),
            preceptDate: self::parseNullableCarbon($attributes['precept_date'] ?? null),
            educationLevel: isset($attributes['education_level']) ? (string) $attributes['education_level'] : null,
            biography: isset($attributes['biography']) ? (string) $attributes['biography'] : null,
            version: (int) ($attributes['version'] ?? 1),
            deletedAt: $audit->getDeletedAt(),
            createdAt: $audit->getCreatedAt(),
            updatedAt: $audit->getUpdatedAt(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
