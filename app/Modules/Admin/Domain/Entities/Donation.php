<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\Enums\DonationPaymentMethod;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain Entity representing a Donation record in the administrative domain.
 */
class Donation extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private int $fundId;

    private ?int $buddhistId;

    private string $donorName;

    private ?string $donorPhone;

    private ?string $donorEmail;

    private bool $isAnonymous;

    private float $amount;

    private string $currency;

    private string $paymentMethod;

    private ?string $paymentReference;

    private ?string $dedicationNote;

    private ?int $relatedEventId;

    private ?int $charityActivityId;

    private string $status;

    private ?Carbon $confirmedAt;

    private ?int $confirmedBy;

    private bool $receiptIssued;

    private ?string $receiptUrl;

    private ?string $createdName;

    private ?string $updatedName;

    private ?string $fundName;

    private ?string $buddhistName;

    private ?string $buddhistPhapDanh;

    private ?string $eventTitle;

    private ?string $charityActivityTitle;

    public function __construct(
        int $id,
        int $fundId,
        ?int $buddhistId,
        string $donorName,
        ?string $donorPhone,
        ?string $donorEmail,
        bool $isAnonymous,
        float $amount,
        string $currency,
        string $paymentMethod,
        ?string $paymentReference,
        ?string $dedicationNote,
        ?int $relatedEventId,
        string $status,
        ?Carbon $confirmedAt,
        ?int $confirmedBy,
        bool $receiptIssued,
        ?string $receiptUrl,
        int $version = 1,
        ?Carbon $deletedAt = null,
        ?Carbon $createdAt = null,
        ?Carbon $updatedAt = null,
        ?int $createdBy = null,
        ?int $updatedBy = null,
        ?string $createdName = null,
        ?string $updatedName = null,
        ?string $fundName = null,
        ?string $buddhistName = null,
        ?int $charityActivityId = null,
        ?string $buddhistPhapDanh = null,
        ?string $eventTitle = null,
        ?string $charityActivityTitle = null
    ) {
        $this->id = $id;
        $this->fundId = $fundId;
        $this->buddhistId = $buddhistId;
        $this->donorName = $donorName;
        $this->donorPhone = $donorPhone;
        $this->donorEmail = $donorEmail;
        $this->isAnonymous = $isAnonymous;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->paymentMethod = $paymentMethod;
        $this->paymentReference = $paymentReference;
        $this->dedicationNote = $dedicationNote;
        $this->relatedEventId = $relatedEventId;
        $this->charityActivityId = $charityActivityId;
        $this->status = $status;
        $this->confirmedAt = $confirmedAt;
        $this->confirmedBy = $confirmedBy;
        $this->receiptIssued = $receiptIssued;
        $this->receiptUrl = $receiptUrl;
        $this->version = $version;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
        $this->fundName = $fundName;
        $this->buddhistName = $buddhistName;
        $this->buddhistPhapDanh = $buddhistPhapDanh;
        $this->eventTitle = $eventTitle;
        $this->charityActivityTitle = $charityActivityTitle;
    }

    /**
     * Validate business constraints before entity creation or mutation.
     * Only donor_name and amount are required.
     *
     * @throws BusinessException
     */
    private static function validateBusinessLogic(
        ?int &$fundId,
        ?string &$donorName,
        ?bool $isAnonymous,
        ?float $amount,
        ?string &$paymentMethod,
        ?string &$status
    ): void {
        if (empty($fundId) || $fundId <= 0) {
            $fundId = 1;
        }

        if (empty($donorName) || mb_strlen(trim((string) $donorName)) < 2) {
            throw new BusinessException('Họ tên người cúng dường không được để trống và phải từ 2 ký tự trở lên');
        }

        if (empty($paymentMethod)) {
            $paymentMethod = 'cash';
        }

        $isNonMonetary = DonationPaymentMethod::tryFrom($paymentMethod)?->isNonMonetary() ?? false;

        if ($isNonMonetary) {
            if ($amount === null || $amount < 0) {
                throw new BusinessException('Giá trị quy đổi không được nhỏ hơn 0');
            }
        } elseif ($amount === null || $amount < 1000) {
            throw new BusinessException('Số tiền cúng dường tối thiểu là 1.000 VNĐ');
        }

        if (empty($status)) {
            $status = DonationStatus::PENDING->value;
        }

        if (DonationStatus::tryFrom($status) === null) {
            throw new BusinessException('Trạng thái giao dịch không hợp lệ');
        }
    }

    /**
     * Factory method for creating a brand new Donation entity instance.
     */
    public static function create(
        ?int $fundId,
        ?int $buddhistId,
        ?string $donorName,
        ?string $donorPhone,
        ?string $donorEmail,
        ?bool $isAnonymous,
        ?float $amount,
        ?string $currency,
        ?string $paymentMethod,
        ?string $paymentReference,
        ?string $dedicationNote,
        ?int $relatedEventId,
        ?string $status,
        ?Carbon $confirmedAt,
        ?int $confirmedBy,
        ?bool $receiptIssued,
        ?string $receiptUrl,
        ?int $createdBy,
        ?int $updatedBy,
        ?int $charityActivityId = null
    ): self {
        self::validateBusinessLogic($fundId, $donorName, $isAnonymous, $amount, $paymentMethod, $status);

        return new self(
            id: 0,
            fundId: (int) $fundId,
            buddhistId: $buddhistId,
            donorName: $donorName ?: 'Phật tử ẩn danh',
            donorPhone: $donorPhone,
            donorEmail: $donorEmail,
            isAnonymous: $isAnonymous ?? false,
            amount: (float) $amount,
            currency: $currency ?? 'VND',
            paymentMethod: $paymentMethod ?: 'cash',
            paymentReference: $paymentReference,
            dedicationNote: $dedicationNote,
            relatedEventId: $relatedEventId,
            status: $status ?: DonationStatus::PENDING->value,
            confirmedAt: $confirmedAt,
            confirmedBy: $confirmedBy,
            receiptIssued: $receiptIssued ?? false,
            receiptUrl: $receiptUrl,
            version: 1,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
            charityActivityId: $charityActivityId
        );
    }

    /**
     * Factory method for updating an existing Donation entity instance.
     */
    public static function update(
        int $id,
        ?int $fundId,
        ?int $buddhistId,
        ?string $donorName,
        ?string $donorPhone,
        ?string $donorEmail,
        ?bool $isAnonymous,
        ?float $amount,
        ?string $currency,
        ?string $paymentMethod,
        ?string $paymentReference,
        ?string $dedicationNote,
        ?int $relatedEventId,
        ?string $status,
        ?Carbon $confirmedAt,
        ?int $confirmedBy,
        ?bool $receiptIssued,
        ?string $receiptUrl,
        int $version,
        ?int $updatedBy,
        ?int $charityActivityId = null
    ): self {
        self::validateBusinessLogic($fundId, $donorName, $isAnonymous, $amount, $paymentMethod, $status);

        return new self(
            id: $id,
            fundId: (int) $fundId,
            buddhistId: $buddhistId,
            donorName: $donorName ?: 'Phật tử ẩn danh',
            donorPhone: $donorPhone,
            donorEmail: $donorEmail,
            isAnonymous: $isAnonymous ?? false,
            amount: (float) $amount,
            currency: $currency ?? 'VND',
            paymentMethod: $paymentMethod ?: 'cash',
            paymentReference: $paymentReference,
            dedicationNote: $dedicationNote,
            relatedEventId: $relatedEventId,
            status: $status ?: DonationStatus::PENDING->value,
            confirmedAt: $confirmedAt,
            confirmedBy: $confirmedBy,
            receiptIssued: $receiptIssued ?? false,
            receiptUrl: $receiptUrl,
            version: $version,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: null,
            updatedBy: $updatedBy,
            charityActivityId: $charityActivityId
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            fundId: (int) ($attributes['fund_id'] ?? 1),
            buddhistId: self::parseNullableInt($attributes['buddhist_id'] ?? null),
            donorName: (string) ($attributes['donor_name'] ?? 'Phật tử ẩn danh'),
            donorPhone: self::normalizeNullableString($attributes['donor_phone'] ?? null),
            donorEmail: self::normalizeNullableString($attributes['donor_email'] ?? null),
            isAnonymous: (bool) ($attributes['is_anonymous'] ?? false),
            amount: (float) ($attributes['amount'] ?? 0),
            currency: (string) ($attributes['currency'] ?? 'VND'),
            paymentMethod: (string) ($attributes['payment_method'] ?? 'cash'),
            paymentReference: self::normalizeNullableString($attributes['payment_reference'] ?? null),
            dedicationNote: self::normalizeNullableString($attributes['dedication_note'] ?? null),
            relatedEventId: self::parseNullableInt($attributes['related_event_id'] ?? null),
            status: (string) ($attributes['status'] ?? DonationStatus::PENDING->value),
            confirmedAt: self::parseNullableCarbon($attributes['confirmed_at'] ?? null),
            confirmedBy: self::parseNullableInt($attributes['confirmed_by'] ?? null),
            receiptIssued: (bool) ($attributes['receipt_issued'] ?? false),
            receiptUrl: self::normalizeNullableString($attributes['receipt_url'] ?? null),
            version: (int) ($attributes['version'] ?? 1),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
            fundName: self::normalizeNullableString($attributes['fund_name'] ?? null),
            buddhistName: self::normalizeNullableString($attributes['buddhist_name'] ?? null),
            charityActivityId: self::parseNullableInt($attributes['charity_activity_id'] ?? null),
            buddhistPhapDanh: self::normalizeNullableString($attributes['buddhist_phap_danh'] ?? null),
            eventTitle: self::normalizeNullableString($attributes['event_title'] ?? null),
            charityActivityTitle: self::normalizeNullableString($attributes['charity_activity_title'] ?? null),
        );
    }

    public function getFundId(): int
    {
        return $this->fundId;
    }

    public function getBuddhistId(): ?int
    {
        return $this->buddhistId;
    }

    public function getDonorName(): string
    {
        return $this->donorName;
    }

    public function getDonorPhone(): ?string
    {
        return $this->donorPhone;
    }

    public function getDonorEmail(): ?string
    {
        return $this->donorEmail;
    }

    public function getIsAnonymous(): bool
    {
        return $this->isAnonymous;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }

    public function getPaymentReference(): ?string
    {
        return $this->paymentReference;
    }

    public function getDedicationNote(): ?string
    {
        return $this->dedicationNote;
    }

    public function getRelatedEventId(): ?int
    {
        return $this->relatedEventId;
    }

    public function getCharityActivityId(): ?int
    {
        return $this->charityActivityId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getConfirmedAt(): ?Carbon
    {
        return $this->confirmedAt;
    }

    public function getConfirmedBy(): ?int
    {
        return $this->confirmedBy;
    }

    public function getReceiptIssued(): bool
    {
        return $this->receiptIssued;
    }

    public function getReceiptUrl(): ?string
    {
        return $this->receiptUrl;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }

    public function getFundName(): ?string
    {
        return $this->fundName;
    }

    public function getBuddhistName(): ?string
    {
        return $this->buddhistName;
    }

    public function getBuddhistPhapDanh(): ?string
    {
        return $this->buddhistPhapDanh;
    }

    public function getEventTitle(): ?string
    {
        return $this->eventTitle;
    }

    public function getCharityActivityTitle(): ?string
    {
        return $this->charityActivityTitle;
    }
}
