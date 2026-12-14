<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\EventRegistration;

use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class EventRegistrationViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $registrableType,
        public readonly int $registrableId,
        public readonly ?int $buddhistId,
        public readonly string $fullName,
        public readonly string $phone,
        public readonly ?string $email,
        public readonly int $numberOfGuests,
        public readonly ?string $specialRequest,
        public readonly string $status,
        public readonly ?int $approvedBy,
        public readonly ?string $approvedAt,
        public readonly ?string $checkedInAt,
        public readonly bool $paymentRequired,
        public readonly ?int $donationId,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(EventRegistrationEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            registrableType: $entity->getRegistrableType(),
            registrableId: $entity->getRegistrableId(),
            buddhistId: $entity->getBuddhistId(),
            fullName: $entity->getFullName(),
            phone: $entity->getPhone(),
            email: $entity->getEmail(),
            numberOfGuests: $entity->getNumberOfGuests(),
            specialRequest: $entity->getSpecialRequest(),
            status: $entity->getStatus(),
            approvedBy: $entity->getApprovedBy(),
            approvedAt: $entity->getApprovedAt()?->toDateTimeString(),
            checkedInAt: $entity->getCheckedInAt()?->toDateTimeString(),
            paymentRequired: $entity->getPaymentRequired(),
            donationId: $entity->getDonationId(),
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
            'registrable_type' => $this->registrableType,
            'registrable_id' => $this->registrableId,
            'buddhist_id' => $this->buddhistId,
            'full_name' => $this->fullName,
            'phone' => $this->phone,
            'email' => $this->email,
            'number_of_guests' => $this->numberOfGuests,
            'special_request' => $this->specialRequest,
            'status' => $this->status,
            'approved_by' => $this->approvedBy,
            'approved_at' => $this->approvedAt,
            'checked_in_at' => $this->checkedInAt,
            'payment_required' => $this->paymentRequired,
            'donation_id' => $this->donationId,
            'deleted_at' => $this->deletedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
