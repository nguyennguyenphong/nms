<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleAbbot;

use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleAbbotViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $dharmaName,
        public readonly ?string $hanNomName,
        public readonly string $fullName,
        public readonly ?int $dateOfBirth,
        public readonly ?int $dateOfDeath,
        public readonly ?int $ordinationYear,
        public readonly string $tenure,
        public readonly ?int $tenureStartYear,
        public readonly ?int $tenureEndYear,
        public readonly bool $isCurrent,
        public readonly ?string $achievements,
        public readonly ?string $note,
        public readonly ?string $education,
        public readonly ?string $lineageSect,
        public readonly ?string $teacherName,
        public readonly ?int $monasticId,
        public readonly ?string $homeTown,
        public readonly bool $isPublished,
        public readonly bool $status,
        public readonly ?string $avatarAbbot,
        public readonly ?string $avatar,
        public readonly int $displayOrder,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly int $version,
        public readonly string $editUrl,
        public readonly string $deleteConfirmationUrl,
        public readonly string $deleteUrl,
        public readonly string $exportPdfUrl,
    ) {}

    public static function fromEntity(TempleAbbotEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            dharmaName: $entity->getDharmaName(),
            hanNomName: $entity->getHanNomName(),
            fullName: $entity->getFullName(),
            dateOfBirth: $entity->getDateOfBirth(),
            dateOfDeath: $entity->getDateOfDeath(),
            ordinationYear: $entity->getOrdinationYear(),
            tenure: $entity->getTenure(),
            tenureStartYear: $entity->getTenureStartYear(),
            tenureEndYear: $entity->getTenureEndYear(),
            isCurrent: $entity->getIsCurrent(),
            achievements: $entity->getAchievements(),
            note: $entity->getNote(),
            education: $entity->getEducation(),
            lineageSect: $entity->getLineageSect(),
            teacherName: $entity->getTeacherName(),
            monasticId: $entity->getMonasticId(),
            homeTown: $entity->getHomeTown(),
            isPublished: $entity->getIsPublished(),
            status: $entity->getStatus(),
            avatarAbbot: $entity->getAvatarAbbot(),
            avatar: $entity->getAvatar(),
            displayOrder: $entity->getDisplayOrder(),
            deletedAt: $entity->getDeletedAt(),
            createdAt: $entity->getCreatedAt() ?? '',
            updatedAt: $entity->getUpdatedAt() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            version: $entity->getVersion(),
            editUrl: route('admin.temple-abbot.edit', $entity->getId()),
            deleteConfirmationUrl: route('admin.temple-abbot.confirmDelete', $entity->getId()),
            deleteUrl: route('admin.temple-abbot.delete', $entity->getId()),
            exportPdfUrl: route('admin.temple-abbot.export-pdf', $entity->getId()),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'dharma_name' => $this->dharmaName,
            'han_nom_name' => $this->hanNomName,
            'full_name' => $this->fullName,
            'date_of_birth' => $this->dateOfBirth,
            'date_of_death' => $this->dateOfDeath,
            'ordination_year' => $this->ordinationYear,
            'tenure' => $this->tenure,
            'tenure_start_year' => $this->tenureStartYear,
            'tenure_end_year' => $this->tenureEndYear,
            'is_current' => $this->isCurrent,
            'achievements' => $this->achievements,
            'note' => $this->note,
            'education' => $this->education,
            'lineage_sect' => $this->lineageSect,
            'teacher_name' => $this->teacherName,
            'monastic_id' => $this->monasticId,
            'home_town' => $this->homeTown,
            'is_published' => $this->isPublished,
            'status' => $this->status,
            'avatar_abbot' => $this->avatarAbbot,
            'avatar' => $this->avatar,
            'display_order' => $this->displayOrder,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'version' => $this->version,
            'edit_url' => $this->editUrl,
            'delete_confirmation_url' => $this->deleteConfirmationUrl,
            'delete_url' => $this->deleteUrl,
            'export_pdf_url' => $this->exportPdfUrl,
        ];
    }
}
