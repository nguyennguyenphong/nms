<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleAbbot;

class TempleAbbotViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $code,
        public readonly string $dharma_name,
        public readonly ?string $han_nom_name,
        public readonly string $full_name,
        public readonly int $date_of_birth,
        public readonly ?int $date_of_death,
        public readonly ?int $ordination_year,
        public readonly ?string $tenure,
        public readonly ?int $tenure_start_year,
        public readonly ?int $tenure_end_year,
        public readonly int $is_current,
        public readonly ?string $achievements,
        public readonly ?string $note,
        public readonly ?string $education,
        public readonly ?string $lineage_sect,
        public readonly ?string $teacher_name,
        public readonly ?int $monastic_id,
        public readonly ?string $home_town,
        public readonly int $is_published,
        public readonly int $status,
        public readonly ?string $avatar_abbot,
        public readonly ?string $avatar,
        public readonly int $display_order,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?string $created_by,
        public readonly ?string $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            dharma_name: $entity->getDharmaName(),
            han_nom_name: $entity->getHanNomName(),
            full_name: $entity->getFullName(),
            date_of_birth: $entity->getDateOfBirth(),
            date_of_death: $entity->getDateOfDeath(),
            ordination_year: $entity->getOrdinationYear(),
            tenure: $entity->getTenure(),
            tenure_start_year: $entity->getTenureStartYear(),
            tenure_end_year: $entity->getTenureEndYear(),
            is_current: $entity->getIsCurrent(),
            achievements: $entity->getAchievements(),
            note: $entity->getNote(),
            education: $entity->getEducation(),
            lineage_sect: $entity->getLineageSect(),
            teacher_name: $entity->getTeacherName(),
            monastic_id: $entity->getMonasticId(),
            home_town: $entity->getHomeTown(),
            is_published: $entity->getIsPublished(),
            status: $entity->getStatus(),
            avatar_abbot: $entity->getAvatarAbbot(),
            avatar: $entity->getAvatar(),
            display_order: $entity->getDisplayOrder(),
            deleted_at: $entity->getDeletedAt(),
            created_at: $entity->getCreatedAt(),
            updated_at: $entity->getUpdatedAt(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            created_code: $entity->getCreatedCode(),
            updated_code: $entity->getUpdatedCode()
        );
    }
}
