<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Domain entity representing a charity or temple project disbursement ledger record.
 */
class TempleDisbursement extends BaseEntity
{
    use HasAuditMetadata;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_DISBURSED = 'disbursed';

    public const STATUS_CANCELLED = 'cancelled';

    private const ALLOWED_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_DISBURSED,
        self::STATUS_CANCELLED,
    ];

    private const MAX_RECIPIENT_NAME_LENGTH = 255;

    private const MAX_PURPOSE_LENGTH = 500;

    private function __construct(
        int $id,
        private int $fundId,
        private ?int $charityActivityId,
        private string $recipientName,
        private float $amount,
        private string $purpose,
        private Carbon $disbursedAt,
        private ?string $receiptImage,
        private string $status,
        private ?int $approvedBy,
        AuditMetadata $audit = new AuditMetadata,
    ) {
        $this->id = $id;
        $this->audit = $audit;

        $this->validate();
    }

    /**
     * Create a new domain entity instance before persistence.
     *
     * @param  array<string, mixed>  $options
     */
    public static function create(
        int $fundId,
        string $recipientName,
        float $amount,
        string $purpose,
        Carbon|string $disbursedAt,
        array $options = [],
    ): self {
        $parsedDisbursedAt = self::parseNullableCarbon($disbursedAt)
            ?? throw new InvalidArgumentException('Disbursement date must be valid.');

        return new self(
            id: 0,
            fundId: $fundId,
            charityActivityId: self::parseNullableInt($options['charity_activity_id'] ?? null),
            recipientName: trim($recipientName),
            amount: $amount,
            purpose: trim($purpose),
            disbursedAt: $parsedDisbursedAt,
            receiptImage: self::normalizeNullableString($options['receipt_image'] ?? null),
            status: (string) ($options['status'] ?? self::STATUS_PENDING),
            approvedBy: self::parseNullableInt($options['approved_by'] ?? null),
            audit: AuditMetadata::fromArray($options),
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        $parsedDisbursedAt = self::parseNullableCarbon($attributes['disbursed_at'] ?? null)
            ?? Carbon::now();

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            fundId: (int) ($attributes['fund_id'] ?? 0),
            charityActivityId: self::parseNullableInt($attributes['charity_activity_id'] ?? null),
            recipientName: (string) ($attributes['recipient_name'] ?? ''),
            amount: (float) ($attributes['amount'] ?? 0.0),
            purpose: (string) ($attributes['purpose'] ?? ''),
            disbursedAt: $parsedDisbursedAt,
            receiptImage: self::normalizeNullableString($attributes['receipt_image'] ?? null),
            status: (string) ($attributes['status'] ?? self::STATUS_PENDING),
            approvedBy: self::parseNullableInt($attributes['approved_by'] ?? null),
            audit: AuditMetadata::fromArray($attributes),
        );
    }

    /**
     * Apply updates to the disbursement while preserving identity and audit info.
     */
    public function applyUpdate(
        int $fundId,
        ?int $charityActivityId,
        string $recipientName,
        float $amount,
        string $purpose,
        Carbon|string $disbursedAt,
        ?string $receiptImage,
        string $status,
        ?int $approvedBy = null,
        ?int $updatedBy = null,
    ): void {
        $parsedDisbursedAt = self::parseNullableCarbon($disbursedAt)
            ?? throw new InvalidArgumentException('Disbursement date must be valid.');

        $this->fundId = $fundId;
        $this->charityActivityId = $charityActivityId;
        $this->recipientName = trim($recipientName);
        $this->amount = $amount;
        $this->purpose = trim($purpose);
        $this->disbursedAt = $parsedDisbursedAt;
        $this->receiptImage = self::normalizeNullableString($receiptImage);
        $this->status = $status;
        $this->approvedBy = $approvedBy;

        $this->refreshAudit($updatedBy);
        $this->validate();
    }

    public function approve(int $approvedBy): void
    {
        if ($approvedBy <= 0) {
            throw new InvalidArgumentException('Approver ID must be valid.');
        }

        $this->status = self::STATUS_APPROVED;
        $this->approvedBy = $approvedBy;
        $this->refreshAudit($approvedBy);
    }

    public function markDisbursed(?int $updatedBy = null): void
    {
        $this->status = self::STATUS_DISBURSED;
        $this->refreshAudit($updatedBy);
    }

    public function cancel(?int $updatedBy = null): void
    {
        $this->status = self::STATUS_CANCELLED;
        $this->refreshAudit($updatedBy);
    }

    private function validate(): void
    {
        if ($this->fundId <= 0) {
            throw new InvalidArgumentException('Donation fund must be valid.');
        }

        self::assertNotEmpty($this->recipientName, 'Disbursement recipient name must not be empty.');
        self::assertMaxLength(
            $this->recipientName,
            self::MAX_RECIPIENT_NAME_LENGTH,
            sprintf('Disbursement recipient name must not exceed %d characters.', self::MAX_RECIPIENT_NAME_LENGTH)
        );

        if ($this->amount <= 0) {
            throw new InvalidArgumentException('Disbursement amount must be greater than zero.');
        }

        self::assertNotEmpty($this->purpose, 'Disbursement purpose must not be empty.');
        self::assertMaxLength(
            $this->purpose,
            self::MAX_PURPOSE_LENGTH,
            sprintf('Disbursement purpose must not exceed %d characters.', self::MAX_PURPOSE_LENGTH)
        );

        if (! in_array($this->status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException(sprintf('Invalid disbursement status: %s.', $this->status));
        }
    }

    public function getFundId(): int
    {
        return $this->fundId;
    }

    public function getCharityActivityId(): ?int
    {
        return $this->charityActivityId;
    }

    public function getRecipientName(): string
    {
        return $this->recipientName;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getPurpose(): string
    {
        return $this->purpose;
    }

    public function getDisbursedAt(): Carbon
    {
        return $this->disbursedAt;
    }

    public function getReceiptImage(): ?string
    {
        return $this->receiptImage;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getApprovedBy(): ?int
    {
        return $this->approvedBy;
    }
}
