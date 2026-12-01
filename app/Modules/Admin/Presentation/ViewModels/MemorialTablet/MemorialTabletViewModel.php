<?php

namespace App\Modules\Admin\Presentation\ViewModels\MemorialTablet;

class MemorialTabletViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $tablet_type,
        public readonly ?int $registrant_buddhist_id,
        public readonly ?string $subject_name,
        public readonly ?string $dharma_name,
        public readonly ?string $date_of_birth,
        public readonly ?string $date_of_death,
        public readonly ?string $relationship,
        public readonly ?string $location_in_hall,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
        public readonly ?int $fee_donation_id,
        public readonly ?string $status,
        public readonly ?string $note,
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
            tablet_type: $entity->getTabletType(),
            registrant_buddhist_id: $entity->getRegistrantBuddhistId(),
            subject_name: $entity->getSubjectName(),
            dharma_name: $entity->getDharmaName(),
            date_of_birth: $entity->getDateOfBirth()?->toDateTimeString(),
            date_of_death: $entity->getDateOfDeath()?->toDateTimeString(),
            relationship: $entity->getRelationship(),
            location_in_hall: $entity->getLocationInHall(),
            start_date: $entity->getStartDate()?->toDateTimeString(),
            end_date: $entity->getEndDate()?->toDateTimeString(),
            fee_donation_id: $entity->getFeeDonationId(),
            status: $entity->getStatus(),
            note: $entity->getNote(),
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
}
