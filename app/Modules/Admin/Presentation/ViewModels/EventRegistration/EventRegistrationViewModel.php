<?php

namespace App\Modules\Admin\Presentation\ViewModels\EventRegistration;

class EventRegistrationViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $registrable_type,
        public readonly ?int $registrable_id,
        public readonly ?int $buddhist_id,
        public readonly ?string $full_name,
        public readonly ?string $phone,
        public readonly ?string $email,
        public readonly ?int $number_of_guests,
        public readonly ?string $special_request,
        public readonly ?string $status,
        public readonly ?int $approved_by,
        public readonly ?string $approved_at,
        public readonly ?string $checked_in_at,
        public readonly ?int $payment_required,
        public readonly ?int $donation_id,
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
            registrable_type: $entity->getRegistrableType(),
            registrable_id: $entity->getRegistrableId(),
            buddhist_id: $entity->getBuddhistId(),
            full_name: $entity->getFullName(),
            phone: $entity->getPhone(),
            email: $entity->getEmail(),
            number_of_guests: $entity->getNumberOfGuests(),
            special_request: $entity->getSpecialRequest(),
            status: $entity->getStatus(),
            approved_by: $entity->getApprovedBy(),
            approved_at: $entity->getApprovedAt()?->toDateTimeString(),
            checked_in_at: $entity->getCheckedInAt()?->toDateTimeString(),
            payment_required: $entity->getPaymentRequired(),
            donation_id: $entity->getDonationId(),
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
