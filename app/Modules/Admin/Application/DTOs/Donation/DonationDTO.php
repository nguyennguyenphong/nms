<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\Donation;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use Carbon\Carbon;

/**
 * Data transfer object for Donation operations.
 */
class DonationDTO extends BaseDTO
{
    public function __construct(
        public readonly int $fundId,
        public readonly ?int $buddhistId,
        public readonly ?string $donorName,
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
        public readonly ?Carbon $confirmedAt,
        public readonly ?int $confirmedBy,
        public readonly bool $receiptIssued,
        public readonly ?string $receiptUrl,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return self::fromArray(
            $data,
            $userId,
            id: self::parsePositiveInt($data['id'] ?? null),
            createdBy: $userId,
            version: null,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return self::fromArray(
            $data,
            $userId,
            id: $id,
            createdBy: null,
            version: (int) ($data['version'] ?? 1),
            operation: 'update',
        );
    }

    /**
     * Convert the DTO to an array payload.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'fund_id' => $this->fundId,
            'buddhist_id' => $this->buddhistId,
            'donor_name' => $this->donorName,
            'donor_phone' => $this->donorPhone,
            'donor_email' => $this->donorEmail,
            'is_anonymous' => $this->isAnonymous,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'payment_method' => $this->paymentMethod,
            'payment_reference' => $this->paymentReference,
            'dedication_note' => $this->dedicationNote,
            'related_event_id' => $this->relatedEventId,
            'charity_activity_id' => $this->charityActivityId,
            'status' => $this->status,
            'confirmed_at' => $this->confirmedAt?->toDateTimeString(),
            'confirmed_by' => $this->confirmedBy,
            'receipt_issued' => $this->receiptIssued,
            'receipt_url' => $this->receiptUrl,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'id' => $this->id,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function fromArray(
        array $data,
        ?int $userId,
        ?int $id,
        ?int $createdBy,
        ?int $version,
        string $operation,
    ): self {
        return new self(
            fundId: self::parsePositiveInt($data['fund_id'] ?? null) ?? 1,
            buddhistId: self::parsePositiveInt($data['buddhist_id'] ?? null),
            donorName: isset($data['donor_name']) ? trim((string) $data['donor_name']) : '',
            donorPhone: self::normalizeNullableString($data['donor_phone'] ?? null),
            donorEmail: self::normalizeNullableString($data['donor_email'] ?? null),
            isAnonymous: ! empty($data['is_anonymous']),
            amount: (float) $data['amount'],
            currency: self::normalizeNullableString($data['currency'] ?? null) ?? 'VND',
            paymentMethod: ! empty($data['payment_method']) ? (string) $data['payment_method'] : 'cash',
            paymentReference: self::normalizeNullableString($data['payment_reference'] ?? null),
            dedicationNote: self::normalizeNullableString($data['dedication_note'] ?? null),
            relatedEventId: self::parsePositiveInt($data['related_event_id'] ?? null),
            charityActivityId: self::parsePositiveInt($data['charity_activity_id'] ?? null),
            status: ! empty($data['status']) ? (string) $data['status'] : DonationStatus::PENDING->value,
            confirmedAt: ! empty($data['confirmed_at']) ? Carbon::parse($data['confirmed_at']) : null,
            confirmedBy: self::parsePositiveInt($data['confirmed_by'] ?? null),
            receiptIssued: ! empty($data['receipt_issued']),
            receiptUrl: self::normalizeNullableString($data['receipt_url'] ?? null),
            updatedBy: $userId,
            createdBy: $createdBy,
            id: $id,
            version: $version,
            operation: $operation,
        );
    }
}
