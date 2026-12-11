<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Donation;

use App\Modules\Admin\Application\DTOs\Donation\DonationDTO;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;

class DonationChangeDetector
{
    public function hasChanges(DonationEntity $entity, DonationDTO $dto): bool
    {
        $entityBuddhistId = $entity->getBuddhistId() ? (int) $entity->getBuddhistId() : null;
        $dtoBuddhistId = $dto->buddhist_id ? (int) $dto->buddhist_id : null;

        $entityRelatedEventId = $entity->getRelatedEventId() ? (int) $entity->getRelatedEventId() : null;
        $dtoRelatedEventId = $dto->related_event_id ? (int) $dto->related_event_id : null;

        $entityCharityActivityId = $entity->getCharityActivityId() ? (int) $entity->getCharityActivityId() : null;
        $dtoCharityActivityId = $dto->charity_activity_id ? (int) $dto->charity_activity_id : null;

        return (int) $entity->getFundId() !== (int) $dto->fund_id
            || $entityBuddhistId !== $dtoBuddhistId
            || trim((string) $entity->getDonorName()) !== trim((string) $dto->donor_name)
            || trim((string) $entity->getDonorPhone()) !== trim((string) $dto->donor_phone)
            || trim((string) $entity->getDonorEmail()) !== trim((string) $dto->donor_email)
            || $entity->getIsAnonymous() !== $dto->is_anonymous
            || $entity->getAmount() !== $dto->amount
            || trim((string) $entity->getCurrency()) !== trim((string) $dto->currency)
            || trim((string) $entity->getPaymentMethod()) !== trim((string) $dto->payment_method)
            || trim((string) $entity->getPaymentReference()) !== trim((string) $dto->payment_reference)
            || str_replace(["\r\n", "\r"], "\n", trim((string) $entity->getDedicationNote())) !== str_replace(["\r\n", "\r"], "\n", trim((string) $dto->dedication_note))
            || $entityRelatedEventId !== $dtoRelatedEventId
            || $entityCharityActivityId !== $dtoCharityActivityId
            || trim((string) $entity->getStatus()) !== trim((string) $dto->status)
            || $entity->getReceiptIssued() !== $dto->receipt_issued
            || ($dto->receipt_url !== null && trim((string) $entity->getReceiptUrl()) !== trim((string) $dto->receipt_url));
    }
}
