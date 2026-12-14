<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\MemorialTablet;

use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class MemorialTabletViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $tabletType,
        public readonly ?int $registrantBuddhistId,
        public readonly string $subjectName,
        public readonly ?string $dharmaName,
        public readonly ?string $dateOfBirth,
        public readonly ?string $dateOfDeath,
        public readonly ?string $relationship,
        public readonly ?string $locationInHall,
        public readonly string $startDate,
        public readonly ?string $endDate,
        public readonly ?int $feeDonationId,
        public readonly string $status,
        public readonly ?string $note,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(MemorialTabletEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            tabletType: $entity->getTabletType(),
            registrantBuddhistId: $entity->getRegistrantBuddhistId(),
            subjectName: $entity->getSubjectName(),
            dharmaName: $entity->getDharmaName(),
            dateOfBirth: $entity->getDateOfBirth()?->toDateTimeString(),
            dateOfDeath: $entity->getDateOfDeath()?->toDateTimeString(),
            relationship: $entity->getRelationship(),
            locationInHall: $entity->getLocationInHall(),
            startDate: $entity->getStartDate()?->toDateTimeString() ?? '',
            endDate: $entity->getEndDate()?->toDateTimeString(),
            feeDonationId: $entity->getFeeDonationId(),
            status: $entity->getStatus(),
            note: $entity->getNote(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'tablet_type' => $this->tabletType,
            'registrant_buddhist_id' => $this->registrantBuddhistId,
            'subject_name' => $this->subjectName,
            'dharma_name' => $this->dharmaName,
            'date_of_birth' => self::formatNullableDatetime($this->dateOfBirth),
            'date_of_death' => self::formatNullableDatetime($this->dateOfDeath),
            'relationship' => $this->relationship,
            'location_in_hall' => $this->locationInHall,
            'start_date' => self::formatNullableDatetime($this->startDate),
            'end_date' => self::formatNullableDatetime($this->endDate),
            'fee_donation_id' => $this->feeDonationId,
            'status' => $this->status,
            'note' => $this->note,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
