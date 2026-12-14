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
        $dtoBuddhistId = $dto->buddhistId ? (int) $dto->buddhistId : null;

        $entityRelatedEventId = $entity->getRelatedEventId() ? (int) $entity->getRelatedEventId() : null;
        $dtoRelatedEventId = $dto->relatedEventId ? (int) $dto->relatedEventId : null;

        $entityCharityActivityId = $entity->getCharityActivityId() ? (int) $entity->getCharityActivityId() : null;
        $dtoCharityActivityId = $dto->charityActivityId ? (int) $dto->charityActivityId : null;

        return (int) $entity->getFundId() !== (int) $dto->fundId
            || $entityBuddhistId !== $dtoBuddhistId
            || trim((string) $entity->getDonorName()) !== trim((string) $dto->donorName)
            || trim((string) $entity->getDonorPhone()) !== trim((string) $dto->donorPhone)
            || trim((string) $entity->getDonorEmail()) !== trim((string) $dto->donorEmail)
            || $entity->getIsAnonymous() !== $dto->isAnonymous
            || $entity->getAmount() !== $dto->amount
            || trim((string) $entity->getCurrency()) !== trim((string) $dto->currency)
            || trim((string) $entity->getPaymentMethod()) !== trim((string) $dto->paymentMethod)
            || trim((string) $entity->getPaymentReference()) !== trim((string) $dto->paymentReference)
            || str_replace(["\r\n", "\r"], "\n", trim((string) $entity->getDedicationNote())) !== str_replace(["\r\n", "\r"], "\n", trim((string) $dto->dedicationNote))
            || $entityRelatedEventId !== $dtoRelatedEventId
            || $entityCharityActivityId !== $dtoCharityActivityId
            || trim((string) $entity->getStatus()) !== trim((string) $dto->status)
            || $entity->getReceiptIssued() !== $dto->receiptIssued
            || ($dto->receiptUrl !== null && trim((string) $entity->getReceiptUrl()) !== trim((string) $dto->receiptUrl));
    }
}
