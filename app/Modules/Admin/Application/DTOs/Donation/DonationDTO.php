<?php

namespace App\Modules\Admin\Application\DTOs\Donation;

use App\Modules\Admin\Domain\Enums\DonationStatus;
use Carbon\Carbon;

/** Data transfer object for Donation operations. */
class DonationDTO
{
    public function __construct(
        public readonly int $fund_id,
        public readonly ?int $buddhist_id,
        public readonly ?string $donor_name,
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
        public readonly ?Carbon $confirmed_at,
        public readonly ?int $confirmed_by,
        public readonly bool $receipt_issued,
        public readonly ?string $receipt_url,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        $isAnonymous = ! empty($data['is_anonymous']) ? true : false;
        $donorName = isset($data['donor_name']) ? trim((string) $data['donor_name']) : '';
        $paymentMethod = ! empty($data['payment_method']) ? (string) $data['payment_method'] : 'cash';
        $status = ! empty($data['status']) ? (string) $data['status'] : DonationStatus::PENDING->value;

        $fundId = ! empty($data['fund_id']) ? (int) $data['fund_id'] : 1;
        $id = ! empty($data['id']) ? trim((string) $data['id']) : null;

        return new self(
            fund_id: $fundId,
            buddhist_id: ! empty($data['buddhist_id']) ? (int) $data['buddhist_id'] : null,
            donor_name: $donorName,
            donor_phone: ! empty($data['donor_phone']) ? trim((string) $data['donor_phone']) : null,
            donor_email: ! empty($data['donor_email']) ? trim((string) $data['donor_email']) : null,
            is_anonymous: $isAnonymous,
            amount: (float) $data['amount'],
            currency: ! empty($data['currency']) ? trim((string) $data['currency']) : 'VND',
            payment_method: $paymentMethod,
            payment_reference: ! empty($data['payment_reference']) ? trim((string) $data['payment_reference']) : null,
            dedication_note: ! empty($data['dedication_note']) ? trim((string) $data['dedication_note']) : null,
            related_event_id: ! empty($data['related_event_id']) ? (int) $data['related_event_id'] : null,
            charity_activity_id: ! empty($data['charity_activity_id']) ? (int) $data['charity_activity_id'] : null,
            status: $status,
            confirmed_at: ! empty($data['confirmed_at']) ? Carbon::parse($data['confirmed_at']) : null,
            confirmed_by: ! empty($data['confirmed_by']) ? (int) $data['confirmed_by'] : null,
            receipt_issued: ! empty($data['receipt_issued']) ? true : false,
            receipt_url: ! empty($data['receipt_url']) ? trim((string) $data['receipt_url']) : null,
            created_by: $userId,
            updated_by: $userId,
            id: $id,
            operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        $isAnonymous = ! empty($data['is_anonymous']) ? true : false;
        $donorName = isset($data['donor_name']) ? trim((string) $data['donor_name']) : '';
        $paymentMethod = ! empty($data['payment_method']) ? (string) $data['payment_method'] : 'cash';
        $status = ! empty($data['status']) ? (string) $data['status'] : DonationStatus::PENDING->value;

        $fundId = ! empty($data['fund_id']) ? (int) $data['fund_id'] : 1;

        return new self(
            id: $id,
            fund_id: $fundId,
            buddhist_id: ! empty($data['buddhist_id']) ? (int) $data['buddhist_id'] : null,
            donor_name: $donorName,
            donor_phone: ! empty($data['donor_phone']) ? trim((string) $data['donor_phone']) : null,
            donor_email: ! empty($data['donor_email']) ? trim((string) $data['donor_email']) : null,
            is_anonymous: $isAnonymous,
            amount: (float) $data['amount'],
            currency: ! empty($data['currency']) ? trim((string) $data['currency']) : 'VND',
            payment_method: $paymentMethod,
            payment_reference: ! empty($data['payment_reference']) ? trim((string) $data['payment_reference']) : null,
            dedication_note: ! empty($data['dedication_note']) ? trim((string) $data['dedication_note']) : null,
            related_event_id: ! empty($data['related_event_id']) ? (int) $data['related_event_id'] : null,
            charity_activity_id: ! empty($data['charity_activity_id']) ? (int) $data['charity_activity_id'] : null,
            status: $status,
            confirmed_at: ! empty($data['confirmed_at']) ? Carbon::parse($data['confirmed_at']) : null,
            confirmed_by: ! empty($data['confirmed_by']) ? (int) $data['confirmed_by'] : null,
            receipt_issued: ! empty($data['receipt_issued']) ? true : false,
            receipt_url: ! empty($data['receipt_url']) ? trim((string) $data['receipt_url']) : null,
            version: (int) ($data['version'] ?? 1),
            updated_by: $userId,
            operation: 'update');
    }

    public function toArray(): array
    {
        return [
            'fund_id' => $this->fund_id,
            'buddhist_id' => $this->buddhist_id,
            'donor_name' => $this->donor_name,
            'donor_phone' => $this->donor_phone,
            'donor_email' => $this->donor_email,
            'is_anonymous' => $this->is_anonymous,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'payment_method' => $this->payment_method,
            'payment_reference' => $this->payment_reference,
            'dedication_note' => $this->dedication_note,
            'related_event_id' => $this->related_event_id,
            'charity_activity_id' => $this->charity_activity_id,
            'status' => $this->status,
            'confirmed_at' => $this->confirmed_at?->toDateTimeString(),
            'confirmed_by' => $this->confirmed_by,
            'receipt_issued' => $this->receipt_issued,
            'receipt_url' => $this->receipt_url,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'id' => $this->id,
        ];
    }
}
