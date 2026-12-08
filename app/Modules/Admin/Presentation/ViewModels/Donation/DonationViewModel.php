<?php

namespace App\Modules\Admin\Presentation\ViewModels\Donation;

use JsonSerializable;

/**
 * ViewModel representing a donation item for list displays and tables.
 */
class DonationViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly int $fund_id,
        public readonly ?int $buddhist_id,
        public readonly string $donor_name,
        public readonly ?string $donor_phone,
        public readonly ?string $donor_email,
        public readonly bool $is_anonymous,
        public readonly float $amount,
        public readonly string $currency,
        public readonly string $payment_method,
        public readonly ?string $payment_reference,
        public readonly ?string $dedication_note,
        public readonly ?int $related_event_id,
        public readonly ?int $charity_activity_id,
        public readonly string $status,
        public readonly ?string $confirmed_at,
        public readonly ?int $confirmed_by,
        public readonly bool $receipt_issued,
        public readonly ?string $receipt_url,
        public readonly int $version,
        public readonly ?string $deleted_at,
        public readonly string $created_at,
        public readonly string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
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
            fund_id: $entity->getFundId(),
            buddhist_id: $entity->getBuddhistId(),
            donor_name: $entity->getDonorName(),
            donor_phone: $entity->getDonorPhone(),
            donor_email: $entity->getDonorEmail(),
            is_anonymous: $entity->getIsAnonymous(),
            amount: $entity->getAmount(),
            currency: $entity->getCurrency(),
            payment_method: $entity->getPaymentMethod(),
            payment_reference: $entity->getPaymentReference(),
            dedication_note: $entity->getDedicationNote(),
            related_event_id: $entity->getRelatedEventId(),
            charity_activity_id: $entity->getCharityActivityId(),
            status: $entity->getStatus(),
            confirmed_at: $entity->getConfirmedAt()?->format('d-m-Y H:i'),
            confirmed_by: $entity->getConfirmedBy(),
            receipt_issued: $entity->getReceiptIssued(),
            receipt_url: $entity->getReceiptUrl(),
            version: (int) ($entity->getVersion() ?? 1),
            deleted_at: $entity->getDeletedAt()?->format('d-m-Y H:i:s'),
            created_at: $entity->getCreatedAt()->format('d-m-Y H:i:s'),
            updated_at: $entity->getUpdatedAt()->format('d-m-Y H:i:s'),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            fund_name: $entity->getFundName(),
            buddhist_name: $entity->getBuddhistName(),
            buddhist_phap_danh: $entity->getBuddhistPhapDanh(),
            event_title: $entity->getEventTitle(),
            charity_activity_title: $entity->getCharityActivityTitle()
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
            'donor_name' => $this->donor_name,
            'donor_phone' => $this->donor_phone,
            'donor_email' => $this->donor_email,
            'is_anonymous' => (bool) $this->is_anonymous,
            'amount' => $this->amount,
            'amount_formatted' => (float) ($this->amount ?? 0) > 0
                ? number_format((float) $this->amount, 0, ',', '.').' VNĐ'
                : ($this->payment_reference ?: trans('admin.donation.inKindBadge')),
            'currency' => $this->currency ?? 'VND',
            'payment_method' => $this->payment_method,
            'payment_method_label' => match ($this->payment_method) {
                'cash' => 'Tiền mặt',
                'bank_transfer', 'bank' => 'Chuyển khoản',
                'momo' => 'Ví MoMo',
                'vnpay' => 'VNPay',
                'zalopay' => 'ZaloPay',
                'card' => 'Thẻ thanh toán',
                'in_kind' => 'Hiện vật / Phẩm vật',
                default => ucfirst((string) $this->payment_method),
            },
            'payment_reference' => $this->payment_reference,
            'dedication_note' => $this->dedication_note,
            'status' => $this->status,
            'status_label' => match ($this->status) {
                'confirmed' => 'Đã xác nhận',
                'failed' => 'Thất bại',
                'refunded' => 'Đã hoàn lại',
                default => 'Chờ đối soát',
            },
            'status_badge' => match ($this->status) {
                'confirmed' => 'success',
                'failed' => 'danger',
                'refunded' => 'secondary',
                default => 'warning',
            },
            'fund_id' => $this->fund_id,
            'fund_name' => $this->fund_name,
            'related_event_id' => $this->related_event_id,
            'charity_activity_id' => $this->charity_activity_id,
            'charity_activity_title' => $this->charity_activity_title,
            'buddhist_id' => $this->buddhist_id,
            'buddhist_name' => $this->buddhist_name,
            'buddhist_phap_danh' => $this->buddhist_phap_danh,
            'event_title' => $this->event_title,
            'confirmed_by' => $this->confirmed_by,
            'receipt_issued' => (bool) $this->receipt_issued,
            'receipt_url' => $this->receipt_url,
            'version' => $this->version,
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => $this->created_at,
            'updated_at_formatted' => $this->updated_at,
            'confirmed_at' => $this->confirmed_at,
            'detail_url' => $this->id ? route('admin.donation.detail', $this->id) : null,
            'delete_url' => $this->id ? route('admin.donation.delete', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.donation.confirmDelete', $this->id) : null,
            'export_pdf_url' => $this->id ? route('admin.donation.export-pdf', $this->id) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
