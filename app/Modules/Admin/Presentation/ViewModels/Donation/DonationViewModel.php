<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\Donation;

use App\Helpers\DateTimeHelper;
use App\Modules\Admin\Domain\Entities\Donation as DonationEntity;
use App\Modules\Admin\Domain\Enums\DonationPaymentMethod;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;
use App\Modules\Common\Application\Services\Setting\SystemSettingService;

/**
 * ViewModel representing a donation item for list displays and tables.
 */
class DonationViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $fundId,
        public readonly ?int $buddhistId,
        public readonly string $donorName,
        public readonly ?string $donorPhone,
        public readonly ?string $donorEmail,
        public readonly bool $isAnonymous,
        public readonly float $amount,
        public readonly string $currency,
        public readonly string $paymentMethod,
        public readonly ?string $paymentReference,
        public readonly ?string $dedicationNote,
        public readonly ?int $relatedEventId,
        public readonly ?int $charityActivityId,
        public readonly string $status,
        public readonly ?string $confirmedAt,
        public readonly ?int $confirmedBy,
        public readonly bool $receiptIssued,
        public readonly ?string $receiptUrl,
        public readonly int $version,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly ?string $fundName,
        public readonly ?string $buddhistName,
        public readonly ?string $buddhistPhapDanh = null,
        public readonly ?string $eventTitle = null,
        public readonly ?string $charityActivityTitle = null,
    ) {}

    public static function fromEntity(DonationEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            fundId: $entity->getFundId(),
            buddhistId: $entity->getBuddhistId(),
            donorName: $entity->getDonorName(),
            donorPhone: $entity->getDonorPhone(),
            donorEmail: $entity->getDonorEmail(),
            isAnonymous: $entity->getIsAnonymous(),
            amount: $entity->getAmount(),
            currency: $entity->getCurrency(),
            paymentMethod: $entity->getPaymentMethod(),
            paymentReference: $entity->getPaymentReference(),
            dedicationNote: $entity->getDedicationNote(),
            relatedEventId: $entity->getRelatedEventId(),
            charityActivityId: $entity->getCharityActivityId(),
            status: $entity->getStatus(),
            confirmedAt: DateTimeHelper::formatNullableDateTime($entity->getConfirmedAt(), 'H:i'),
            confirmedBy: $entity->getConfirmedBy(),
            receiptIssued: $entity->getReceiptIssued(),
            receiptUrl: $entity->getReceiptUrl(),
            version: (int) ($entity->getVersion() ?? 1),
            deletedAt: DateTimeHelper::formatNullableDateTime($entity->getDeletedAt()),
            createdAt: DateTimeHelper::formatNullableDateTime($entity->getCreatedAt()) ?? '',
            updatedAt: DateTimeHelper::formatNullableDateTime($entity->getUpdatedAt()) ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            fundName: $entity->getFundName(),
            buddhistName: $entity->getBuddhistName(),
            buddhistPhapDanh: $entity->getBuddhistPhapDanh(),
            eventTitle: $entity->getEventTitle(),
            charityActivityTitle: $entity->getCharityActivityTitle(),
        );
    }

    /**
     * Convert ViewModel to an array suitable for Datatables and API responses.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'donor_name' => $this->donorName,
            'donor_phone' => $this->donorPhone,
            'donor_email' => $this->donorEmail,
            'is_anonymous' => (bool) $this->isAnonymous,
            'amount' => $this->amount,
            'amount_formatted' => (float) ($this->amount ?? 0) > 0
                ? app(SystemSettingService::class)->formatCurrency((float) $this->amount, $this->currency)
                : ($this->paymentReference ?: trans('admin.donation.inKindBadge')),
            'currency' => $this->currency ?? app(SystemSettingService::class)->getCurrency(),
            'payment_method' => $this->paymentMethod,
            'payment_method_label' => DonationPaymentMethod::tryFrom($this->paymentMethod)?->label()
                ?? match ($this->paymentMethod) {
                    'bank' => 'Chuyển khoản',
                    default => ucfirst((string) $this->paymentMethod),
                },
            'payment_reference' => $this->paymentReference,
            'dedication_note' => $this->dedicationNote,
            'status' => $this->status,
            'status_label' => DonationStatus::tryFrom($this->status)?->label() ?? DonationStatus::PENDING->label(),
            'status_badge' => DonationStatus::tryFrom($this->status)?->badge() ?? DonationStatus::PENDING->badge(),
            'fund_id' => $this->fundId,
            'fund_name' => $this->fundName,
            'related_event_id' => $this->relatedEventId,
            'charity_activity_id' => $this->charityActivityId,
            'charity_activity_title' => $this->charityActivityTitle,
            'buddhist_id' => $this->buddhistId,
            'buddhist_name' => $this->buddhistName,
            'buddhist_phap_danh' => $this->buddhistPhapDanh,
            'event_title' => $this->eventTitle,
            'confirmed_by' => $this->confirmedBy,
            'receipt_issued' => (bool) $this->receiptIssued,
            'receipt_url' => $this->receiptUrl,
            'version' => $this->version,
            'created_name' => $this->createdName ?? '-',
            'updated_name' => $this->updatedName ?? '-',
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_at_formatted' => $this->createdAt,
            'updated_at_formatted' => $this->updatedAt,
            'confirmed_at' => $this->confirmedAt,
            'detail_url' => $this->id ? route('admin.donation.detail', $this->id) : null,
            'delete_url' => $this->id ? route('admin.donation.delete', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.donation.confirmDelete', $this->id) : null,
            'export_pdf_url' => $this->id ? route('admin.donation.export-pdf', $this->id) : null,
        ];
    }
}
