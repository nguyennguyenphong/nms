<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class TempleAbbot
{
    private int $id;

    private string $code;

    private string $dharma_name;

    private ?string $han_nom_name;

    private string $full_name;

    private int $date_of_birth;

    private ?int $date_of_death;

    private ?int $ordination_year;

    private ?string $tenure;

    private ?int $tenure_start_year;

    private ?int $tenure_end_year;

    private int $is_current;

    private ?string $achievements;

    private ?string $note;

    private ?string $education;

    private ?string $lineage_sect;

    private ?string $teacher_name;

    private ?int $monastic_id;

    private ?string $home_town;

    private int $is_published;

    private int $status;

    private ?string $avatar;

    private int $display_order;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?string $created_by;

    private ?string $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    private ?string $created_code;

    private ?string $updated_code;

    public function __construct(
        int $id,
        string $code,
        string $dharma_name,
        ?string $han_nom_name,
        string $full_name,
        int $date_of_birth,
        ?int $date_of_death,
        ?int $ordination_year,
        ?string $tenure,
        ?int $tenure_start_year,
        ?int $tenure_end_year,
        int $is_current,
        ?string $achievements,
        ?string $note,
        ?string $education,
        ?string $lineage_sect,
        ?string $teacher_name,
        ?int $monastic_id,
        ?string $home_town,
        int $is_published,
        int $status,
        ?string $avatar,
        int $display_order,
        int $version,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?string $created_by,
        ?string $updated_by,
        ?string $created_name,
        ?string $updated_name,
        ?string $created_code,
        ?string $updated_code
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->dharma_name = $dharma_name;
        $this->han_nom_name = $han_nom_name;
        $this->full_name = $full_name;
        $this->date_of_birth = $date_of_birth;
        $this->date_of_death = $date_of_death;
        $this->ordination_year = $ordination_year;
        $this->tenure = $tenure;
        $this->tenure_start_year = $tenure_start_year;
        $this->tenure_end_year = $tenure_end_year;
        $this->is_current = $is_current;
        $this->achievements = $achievements;
        $this->note = $note;
        $this->education = $education;
        $this->lineage_sect = $lineage_sect;
        $this->teacher_name = $teacher_name;
        $this->monastic_id = $monastic_id;
        $this->home_town = $home_town;
        $this->is_published = $is_published;
        $this->status = $status;
        $this->avatar = $avatar;
        $this->display_order = $display_order;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->created_code = $created_code;
        $this->updated_code = $updated_code;
    }

    private static function validateBusinessLogic(
        string $dharma_name,
        string $full_name,
        int $date_of_birth,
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
        if ($date_of_birth < 0) {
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
        if ($ordination_year !== null && $ordination_year < $date_of_birth) {
            throw new BusinessException('Năm thọ giới (xuất gia) không thể nhỏ hơn năm sinh');
        }
        if ($date_of_death !== null && $date_of_death < $date_of_birth) {
            throw new BusinessException('Năm viên tịch không thể nhỏ hơn năm sinh');
        }
        if ($date_of_death !== null && $ordination_year !== null && $date_of_death < $ordination_year) {
            throw new BusinessException('Năm viên tịch không thể nhỏ hơn năm thọ giới (xuất gia)');
        }
        if ($tenure_start_year !== null && $tenure_start_year < $date_of_birth) {
            throw new BusinessException('Năm bắt đầu nhiệm kỳ không thể nhỏ hơn năm sinh');
        }
        if ($tenure_start_year !== null && $tenure_end_year !== null && $tenure_end_year < $tenure_start_year) {
            throw new BusinessException('Năm kết thúc nhiệm kỳ không thể nhỏ hơn năm bắt đầu nhiệm kỳ');
        }
    }

    public static function create(
        string $code,
        string $dharma_name,
        ?string $han_nom_name,
        string $full_name,
        int $date_of_birth,
        ?int $date_of_death,
        ?int $ordination_year,
        ?string $tenure,
        ?int $tenure_start_year,
        ?int $tenure_end_year,
        int $is_current,
        ?string $achievements,
        ?string $note,
        ?string $education,
        ?string $lineage_sect,
        ?string $teacher_name,
        ?int $monastic_id,
        ?string $home_town,
        int $is_published,
        int $status,
        ?string $avatar,
        int $display_order,
        ?string $created_by,
        ?string $updated_by
    ): self {
        self::validateBusinessLogic(
            $dharma_name, $full_name, $date_of_birth,
            $date_of_death, $ordination_year,
            $tenure_start_year, $tenure_end_year, $display_order
        );

        return new self(
            id: 0,
            code: $code,
            dharma_name: $dharma_name,
            han_nom_name: $han_nom_name,
            full_name: $full_name,
            date_of_birth: $date_of_birth,
            date_of_death: $date_of_death,
            ordination_year: $ordination_year,
            tenure: $tenure,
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
            created_code: null,
            updated_code: null
        );
    }

    public static function update(
        int $id,
        string $code,
        string $dharma_name,
        ?string $han_nom_name,
        string $full_name,
        int $date_of_birth,
        ?int $date_of_death,
        ?int $ordination_year,
        ?string $tenure,
        ?int $tenure_start_year,
        ?int $tenure_end_year,
        int $is_current,
        ?string $achievements,
        ?string $note,
        ?string $education,
        ?string $lineage_sect,
        ?string $teacher_name,
        ?int $monastic_id,
        ?string $home_town,
        int $is_published,
        int $status,
        ?string $avatar,
        int $display_order,
        int $version,
        ?string $updated_by
    ): self {
        self::validateBusinessLogic(
            $dharma_name, $full_name, $date_of_birth,
            $date_of_death, $ordination_year,
            $tenure_start_year, $tenure_end_year, $display_order
        );

        return new self(
            id: $id,
            code: $code,
            dharma_name: $dharma_name,
            han_nom_name: $han_nom_name,
            full_name: $full_name,
            date_of_birth: $date_of_birth,
            date_of_death: $date_of_death,
            ordination_year: $ordination_year,
            tenure: $tenure,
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
            created_code: null,
            updated_code: null
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getDharmaName(): string
    {
        return $this->dharma_name;
    }

    public function getHanNomName(): ?string
    {
        return $this->han_nom_name;
    }

    public function getFullName(): string
    {
        return $this->full_name;
    }

    public function getDateOfBirth(): int
    {
        return $this->date_of_birth;
    }

    public function getDateOfDeath(): ?int
    {
        return $this->date_of_death;
    }

    public function getOrdinationYear(): ?int
    {
        return $this->ordination_year;
    }

    public function getTenure(): ?string
    {
        return $this->tenure;
    }

    public function getTenureStartYear(): ?int
    {
        return $this->tenure_start_year;
    }

    public function getTenureEndYear(): ?int
    {
        return $this->tenure_end_year;
    }

    public function getIsCurrent(): int
    {
        return $this->is_current;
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
        return $this->lineage_sect;
    }

    public function getTeacherName(): ?string
    {
        return $this->teacher_name;
    }

    public function getMonasticId(): ?int
    {
        return $this->monastic_id;
    }

    public function getHomeTown(): ?string
    {
        return $this->home_town;
    }

    public function getIsPublished(): int
    {
        return $this->is_published;
    }

    public function getStatus(): int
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
        return $this->display_order;
    }

    public function getDeletedAt(): ?string
    {
        return $this->deleted_at?->format('d-m-Y H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at?->format('d-m-Y H:i:s');
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updated_at?->format('d-m-Y H:i:s');
    }

    public function getCreatedBy(): ?string
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?string
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name ?? null;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name ?? null;
    }

    public function getCreatedCode(): ?string
    {
        return $this->created_code ?? null;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code ?? null;
    }
}
