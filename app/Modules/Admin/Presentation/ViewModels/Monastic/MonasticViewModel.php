<?php

namespace App\Modules\Admin\Presentation\ViewModels\Monastic;

class MonasticViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $code,
        public readonly int $version,
        public readonly ?int $user_id,
        public readonly string $dharma_name,
        public readonly ?string $full_name,
        public readonly ?string $han_nom_name,
        public readonly ?string $lineage_sect,
        public readonly ?string $teacher_name,
        public readonly string $gender,
        public readonly ?string $role_at_temple,
        public readonly ?string $rank_title,
        public readonly ?string $avatar,
        public readonly int $display_order,
        public readonly int $is_current,
        public readonly int $is_published,
        public readonly int $is_deceased,
        public readonly ?int $date_of_death,
        public readonly ?string $ordination_date,
        public readonly ?string $precept_date,
        public readonly ?string $education_level,
        public readonly ?string $biography,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            version: $entity->getVersion(),
            user_id: $entity->getUserId(),
            dharma_name: $entity->getDharmaName(),
            full_name: $entity->getFullName(),
            han_nom_name: $entity->getHanNomName(),
            lineage_sect: $entity->getLineageSect(),
            teacher_name: $entity->getTeacherName(),
            gender: $entity->getGender(),
            role_at_temple: $entity->getRoleAtTemple(),
            rank_title: $entity->getRankTitle(),
            avatar: $entity->getAvatar(),
            display_order: (int) ($entity->getDisplayOrder() ?? 1),
            is_current: (int) ($entity->getIsCurrent() ?? 1),
            is_published: (int) ($entity->getIsPublished() ?? 1),
            is_deceased: (int) ($entity->getIsDeceased() ?? 0),
            date_of_death: $entity->getDateOfDeath(),
            ordination_date: $entity->getOrdinationDate()?->toDateTimeString(),
            precept_date: $entity->getPreceptDate()?->toDateTimeString(),
            education_level: $entity->getEducationLevel(),
            biography: $entity->getBiography(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
        );
    }

    /**
     * Convert the view model to the JSON row shape used by server-side tables.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'version' => $this->version,
            'user_id' => $this->user_id,
            'dharma_name' => $this->dharma_name,
            'full_name' => $this->full_name,
            'han_nom_name' => $this->han_nom_name,
            'lineage_sect' => $this->lineage_sect,
            'teacher_name' => $this->teacher_name,
            'gender' => $this->gender,
            'role_at_temple' => $this->role_at_temple,
            'rank_title' => $this->rank_title,
            'avatar' => $this->avatar,
            'display_order' => $this->display_order,
            'is_current' => $this->is_current,
            'is_published' => $this->is_published,
            'is_deceased' => $this->is_deceased,
            'date_of_death' => $this->date_of_death,
            'ordination_date' => $this->ordination_date,
            'precept_date' => $this->precept_date,
            'education_level' => $this->education_level,
            'biography' => $this->biography,
            'deleted_at' => $this->deleted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_name' => $this->created_name,
            'created_code' => $this->created_code,
            'updated_name' => $this->updated_name,
            'updated_code' => $this->updated_code,
        ];
    }
}
