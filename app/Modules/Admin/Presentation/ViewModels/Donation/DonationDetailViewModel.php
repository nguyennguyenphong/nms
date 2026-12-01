<?php

namespace App\Modules\Admin\Presentation\ViewModels\Donation;

/**
 * ViewModel representing detailed donation attributes for edit and show views.
 */
class DonationDetailViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $code,
        public readonly ?int $fund_id,
        public readonly ?int $buddhist_id,
        public readonly ?string $donor_name,
        public readonly ?string $donor_phone,
        public readonly ?string $donor_email,
        public readonly int $is_anonymous,
        public readonly int $amount,
        public readonly string $currency,
        public readonly string $payment_method,
        public readonly ?string $payment_reference,
        public readonly ?string $dedication_note,
        public readonly ?int $related_event_id,
        public readonly ?int $charity_activity_id,
        public readonly string $status,
        public readonly ?string $confirmed_at,
        public readonly ?int $confirmed_by,
        public readonly int $receipt_issued,
        public readonly ?string $receipt_url,
        public readonly int $version,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code,
        public readonly ?string $fund_name,
        public readonly ?string $buddhist_name,
        public readonly ?string $buddhist_phap_danh = null,
        public readonly ?string $event_title = null,
        public readonly ?string $charity_activity_title = null
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            fund_id: $entity->getFundId(),
            buddhist_id: $entity->getBuddhistId(),
            donor_name: $entity->getDonorName(),
            donor_phone: $entity->getDonorPhone(),
            donor_email: $entity->getDonorEmail(),
            is_anonymous: $entity->getIsAnonymous() ?? 0,
            amount: $entity->getAmount() ?? 0,
            currency: $entity->getCurrency() ?? 'VND',
            payment_method: $entity->getPaymentMethod() ?? 'cash',
            payment_reference: $entity->getPaymentReference(),
            dedication_note: $entity->getDedicationNote(),
            related_event_id: $entity->getRelatedEventId(),
            charity_activity_id: $entity->getCharityActivityId(),
            status: $entity->getStatus() ?? 'pending',
            confirmed_at: $entity->getConfirmedAt()?->format('d-m-Y H:i'),
            confirmed_by: $entity->getConfirmedBy(),
            receipt_issued: $entity->getReceiptIssued() ?? 0,
            receipt_url: $entity->getReceiptUrl(),
            version: $entity->getVersion(),
            deleted_at: $entity->getDeletedAt()?->format('d-m-Y H:i:s'),
            created_at: $entity->getCreatedAt()?->format('d-m-Y H:i:s'),
            updated_at: $entity->getUpdatedAt()?->format('d-m-Y H:i:s'),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode(),
            fund_name: $entity->getFundName(),
            buddhist_name: $entity->getBuddhistName(),
            buddhist_phap_danh: $entity->getBuddhistPhapDanh(),
            event_title: $entity->getEventTitle(),
            charity_activity_title: $entity->getCharityActivityTitle()
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
