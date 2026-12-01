<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class Monastic
{
    private ?int $id;

    private ?string $code;

    private ?int $user_id;

    private string $dharma_name;

    private ?string $full_name;

    private ?string $han_nom_name;

    private ?string $lineage_sect;

    private ?string $teacher_name;

    private string $gender;

    private ?string $role_at_temple;

    private ?string $rank_title;

    private ?string $avatar;

    private ?int $display_order;

    private ?int $is_current;

    private ?int $is_published;

    private ?int $is_deceased;

    private ?int $date_of_death;

    private ?Carbon $ordination_date;

    private ?Carbon $precept_date;

    private ?string $education_level;

    private ?string $biography;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    public function __construct(
        ?int $id,
        ?string $code,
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
        ?int $is_current,
        ?int $is_published,
        ?int $is_deceased,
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
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->user_id = $user_id;
        $this->dharma_name = $dharma_name;
        $this->full_name = $full_name;
        $this->han_nom_name = $han_nom_name;
        $this->lineage_sect = $lineage_sect;
        $this->teacher_name = $teacher_name;
        $this->gender = $gender;
        $this->role_at_temple = $role_at_temple;
        $this->rank_title = $rank_title;
        $this->avatar = $avatar;
        $this->display_order = $display_order;
        $this->is_current = $is_current;
        $this->is_published = $is_published;
        $this->is_deceased = $is_deceased;
        $this->date_of_death = $date_of_death;
        $this->ordination_date = $ordination_date;
        $this->precept_date = $precept_date;
        $this->education_level = $education_level;
        $this->biography = $biography;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
    }

    /* =======================================================
     | BUSINESS LOGIC
     |=======================================================*/

    /**
     * Validate monastic business rules.
     */
    private static function validateBusinessLogic(string $dharma_name): void
    {
        if (empty(trim($dharma_name))) {
            throw new BusinessException('Pháp danh tăng ni không được để trống');
        }
    }

    /* =======================================================
     | FACTORY METHODS
     |=======================================================*/

    /**
     * Create a new monastic entity.
     */
    public static function create(
        ?string $code,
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
        ?int $is_current,
        ?int $is_published,
        ?int $is_deceased,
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
            $code,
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
            $display_order,
            $is_current,
            $is_published,
            $is_deceased,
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
        ?int $id,
        ?string $code,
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
        ?int $is_current,
        ?int $is_published,
        ?int $is_deceased,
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
            $code,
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
            $display_order,
            $is_current,
            $is_published,
            $is_deceased,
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

    /* =======================================================
     | GETTERS
     |=======================================================*/

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getDharmaName(): string
    {
        return $this->dharma_name;
    }

    public function getFullName(): ?string
    {
        return $this->full_name;
    }

    public function getHanNomName(): ?string
    {
        return $this->han_nom_name;
    }

    public function getLineageSect(): ?string
    {
        return $this->lineage_sect;
    }

    public function getTeacherName(): ?string
    {
        return $this->teacher_name;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

    public function getRoleAtTemple(): ?string
    {
        return $this->role_at_temple;
    }

    public function getRankTitle(): ?string
    {
        return $this->rank_title;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function getDisplayOrder(): ?int
    {
        return $this->display_order;
    }

    public function getIsCurrent(): ?int
    {
        return $this->is_current;
    }

    public function getIsPublished(): ?int
    {
        return $this->is_published;
    }

    public function getIsDeceased(): ?int
    {
        return $this->is_deceased;
    }

    public function getDateOfDeath(): ?int
    {
        return $this->date_of_death;
    }

    public function getOrdinationDate(): ?Carbon
    {
        return $this->ordination_date;
    }

    public function getPreceptDate(): ?Carbon
    {
        return $this->precept_date;
    }

    public function getEducationLevel(): ?string
    {
        return $this->education_level;
    }

    public function getBiography(): ?string
    {
        return $this->biography;
    }

    public function getVersion(): int
    {
        return $this->version;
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

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }

    /* =======================================================
     | DOMAIN-SPECIFIC GETTERS
     |=======================================================*/

    /**
     * Get the Buddhist name of the monastic.
     */
    public function getBuddhistName(): ?string
    {
        return $this->dharma_name;
    }

    /**
     * Get the display name of the monastic.
     */
    public function getName(): string
    {
        return $this->full_name ?? $this->dharma_name;
    }
}
