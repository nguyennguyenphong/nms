<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Monastic;

use App\Modules\Admin\Domain\Entities\Monastic as MonasticEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class MonasticViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $version,
        public readonly ?int $userId,
        public readonly string $dharmaName,
        public readonly ?string $fullName,
        public readonly ?string $hanNomName,
        public readonly ?string $lineageSect,
        public readonly ?string $teacherName,
        public readonly string $gender,
        public readonly ?string $roleAtTemple,
        public readonly ?string $rankTitle,
        public readonly ?string $avatar,
        public readonly int $displayOrder,
        public readonly bool $isCurrent,
        public readonly bool $isPublished,
        public readonly bool $isDeceased,
        public readonly ?int $dateOfDeath,
        public readonly ?string $ordinationDate,
        public readonly ?string $preceptDate,
        public readonly ?string $educationLevel,
        public readonly ?string $biography,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly string $genderLabel,
        public readonly string $detailUrl,
        public readonly string $deleteConfirmationUrl,
        public readonly string $deleteUrl,
    ) {}

    public static function fromEntity(MonasticEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            version: $entity->getVersion(),
            userId: $entity->getUserId(),
            dharmaName: $entity->getDharmaName(),
            fullName: $entity->getFullName(),
            hanNomName: $entity->getHanNomName(),
            lineageSect: $entity->getLineageSect(),
            teacherName: $entity->getTeacherName(),
            gender: $entity->getGender(),
            roleAtTemple: $entity->getRoleAtTemple(),
            rankTitle: $entity->getRankTitle(),
            avatar: $entity->getAvatar(),
            displayOrder: (int) ($entity->getDisplayOrder() ?? 1),
            isCurrent: $entity->getIsCurrent() ?? true,
            isPublished: $entity->getIsPublished() ?? true,
            isDeceased: $entity->getIsDeceased() ?? false,
            dateOfDeath: $entity->getDateOfDeath(),
            ordinationDate: $entity->getOrdinationDate()?->toDateTimeString(),
            preceptDate: $entity->getPreceptDate()?->toDateTimeString(),
            educationLevel: $entity->getEducationLevel(),
            biography: $entity->getBiography(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            genderLabel: trans('admin.monastic.genders.'.$entity->getGender()),
            detailUrl: route('admin.monastic.detail', $entity->getId()),
            deleteConfirmationUrl: route('admin.monastic.confirmDelete', $entity->getId()),
            deleteUrl: route('admin.monastic.delete', $entity->getId()),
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
            'version' => $this->version,
            'user_id' => $this->userId,
            'dharma_name' => $this->dharmaName,
            'full_name' => $this->fullName,
            'han_nom_name' => $this->hanNomName,
            'lineage_sect' => $this->lineageSect,
            'teacher_name' => $this->teacherName,
            'gender' => $this->gender,
            'role_at_temple' => $this->roleAtTemple,
            'rank_title' => $this->rankTitle,
            'avatar' => $this->avatar,
            'display_order' => $this->displayOrder,
            'is_current' => $this->isCurrent,
            'is_published' => $this->isPublished,
            'is_deceased' => $this->isDeceased,
            'date_of_death' => $this->dateOfDeath,
            'ordination_date' => self::formatNullableDatetime($this->ordinationDate),
            'precept_date' => self::formatNullableDatetime($this->preceptDate),
            'education_level' => $this->educationLevel,
            'biography' => $this->biography,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'gender_label' => $this->genderLabel,
            'detail_url' => $this->detailUrl,
            'delete_confirmation_url' => $this->deleteConfirmationUrl,
            'delete_url' => $this->deleteUrl,
        ];
    }
}
