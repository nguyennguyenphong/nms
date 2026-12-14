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
        int $fund_id,
        ?int $buddhist_id,
        string $donor_name,
        ?string $donor_phone,
        ?string $donor_email,
        bool $is_anonymous,
        float $amount,
        string $currency,
        string $payment_method,
        ?string $payment_reference,
        ?string $dedication_note,
        ?int $related_event_id,
        string $status,
        ?Carbon $confirmed_at,
        ?int $confirmed_by,
        bool $receipt_issued,
        ?string $receipt_url,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $fund_name = null,
        ?string $buddhist_name = null,
        ?int $charity_activity_id = null,
        ?string $buddhist_phap_danh = null,
        ?string $event_title = null,
        ?string $charity_activity_title = null
    ) {
        $this->id = $id;
        $this->fundId = $fund_id;
        $this->buddhistId = $buddhist_id;
        $this->donorName = $donor_name;
        $this->donorPhone = $donor_phone;
        $this->donorEmail = $donor_email;
        $this->isAnonymous = $is_anonymous;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->paymentMethod = $payment_method;
        $this->paymentReference = $payment_reference;
        $this->dedicationNote = $dedication_note;
        $this->relatedEventId = $related_event_id;
        $this->charityActivityId = $charity_activity_id;
        $this->status = $status;
        $this->confirmedAt = $confirmed_at;
        $this->confirmedBy = $confirmed_by;
        $this->receiptIssued = $receipt_issued;
        $this->receiptUrl = $receipt_url;
        $this->version = $version;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
        $this->fundName = $fund_name;
        $this->buddhistName = $buddhist_name;
        $this->buddhistPhapDanh = $buddhist_phap_danh;
        $this->eventTitle = $event_title;
        $this->charityActivityTitle = $charity_activity_title;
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
        ?int $fund_id,
        ?int $buddhist_id,
        ?string $donor_name,
        ?string $donor_phone,
        ?string $donor_email,
        ?bool $is_anonymous,
        ?float $amount,
        ?string $currency,
        ?string $payment_method,
        ?string $payment_reference,
        ?string $dedication_note,
        ?int $related_event_id,
        ?string $status,
        ?Carbon $confirmed_at,
        ?int $confirmed_by,
        ?bool $receipt_issued,
        ?string $receipt_url,
        ?int $created_by,
        ?int $updated_by,
        ?int $charity_activity_id = null
    ): self {
        self::validateBusinessLogic($fund_id, $donor_name, $is_anonymous, $amount, $payment_method, $status);

        return new self(
            id: 0,
            fund_id: (int) $fund_id,
            buddhist_id: $buddhist_id,
            donor_name: $donor_name ?: 'Phật tử ẩn danh',
            donor_phone: $donor_phone,
            donor_email: $donor_email,
            is_anonymous: $is_anonymous ?? false,
            amount: (float) $amount,
            currency: $currency ?? 'VND',
            payment_method: $payment_method ?: 'cash',
            payment_reference: $payment_reference,
            dedication_note: $dedication_note,
            related_event_id: $related_event_id,
            status: $status ?: DonationStatus::PENDING->value,
            confirmed_at: $confirmed_at,
            confirmed_by: $confirmed_by,
            receipt_issued: $receipt_issued ?? false,
            receipt_url: $receipt_url,
            version: 1,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by,
            charity_activity_id: $charity_activity_id
        );
    }

    /**
     * Factory method for updating an existing Donation entity instance.
     */
    public static function update(
        int $id,
        ?int $fund_id,
        ?int $buddhist_id,
        ?string $donor_name,
        ?string $donor_phone,
        ?string $donor_email,
        ?bool $is_anonymous,
        ?float $amount,
        ?string $currency,
        ?string $payment_method,
        ?string $payment_reference,
        ?string $dedication_note,
        ?int $related_event_id,
        ?string $status,
        ?Carbon $confirmed_at,
        ?int $confirmed_by,
        ?bool $receipt_issued,
        ?string $receipt_url,
        int $version,
        ?int $updated_by,
        ?int $charity_activity_id = null
    ): self {
        self::validateBusinessLogic($fund_id, $donor_name, $is_anonymous, $amount, $payment_method, $status);

        return new self(
            id: $id,
            fund_id: (int) $fund_id,
            buddhist_id: $buddhist_id,
            donor_name: $donor_name ?: 'Phật tử ẩn danh',
            donor_phone: $donor_phone,
            donor_email: $donor_email,
            is_anonymous: $is_anonymous ?? false,
            amount: (float) $amount,
            currency: $currency ?? 'VND',
            payment_method: $payment_method ?: 'cash',
            payment_reference: $payment_reference,
            dedication_note: $dedication_note,
            related_event_id: $related_event_id,
            status: $status ?: DonationStatus::PENDING->value,
            confirmed_at: $confirmed_at,
            confirmed_by: $confirmed_by,
            receipt_issued: $receipt_issued ?? false,
            receipt_url: $receipt_url,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by,
            charity_activity_id: $charity_activity_id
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
            fund_id: (int) ($attributes['fund_id'] ?? 1),
            buddhist_id: self::parseNullableInt($attributes['buddhist_id'] ?? null),
            donor_name: (string) ($attributes['donor_name'] ?? 'Phật tử ẩn danh'),
            donor_phone: self::normalizeNullableString($attributes['donor_phone'] ?? null),
            donor_email: self::normalizeNullableString($attributes['donor_email'] ?? null),
            is_anonymous: (bool) ($attributes['is_anonymous'] ?? false),
            amount: (float) ($attributes['amount'] ?? 0),
            currency: (string) ($attributes['currency'] ?? 'VND'),
            payment_method: (string) ($attributes['payment_method'] ?? 'cash'),
            payment_reference: self::normalizeNullableString($attributes['payment_reference'] ?? null),
            dedication_note: self::normalizeNullableString($attributes['dedication_note'] ?? null),
            related_event_id: self::parseNullableInt($attributes['related_event_id'] ?? null),
            status: (string) ($attributes['status'] ?? DonationStatus::PENDING->value),
            confirmed_at: self::parseNullableCarbon($attributes['confirmed_at'] ?? null),
            confirmed_by: self::parseNullableInt($attributes['confirmed_by'] ?? null),
            receipt_issued: (bool) ($attributes['receipt_issued'] ?? false),
            receipt_url: self::normalizeNullableString($attributes['receipt_url'] ?? null),
            version: (int) ($attributes['version'] ?? 1),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
            updated_name: self::normalizeNullableString($attributes['updated_name'] ?? null),
            fund_name: self::normalizeNullableString($attributes['fund_name'] ?? null),
            buddhist_name: self::normalizeNullableString($attributes['buddhist_name'] ?? null),
            charity_activity_id: self::parseNullableInt($attributes['charity_activity_id'] ?? null),
            buddhist_phap_danh: self::normalizeNullableString($attributes['buddhist_phap_danh'] ?? null),
            event_title: self::normalizeNullableString($attributes['event_title'] ?? null),
            charity_activity_title: self::normalizeNullableString($attributes['charity_activity_title'] ?? null),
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
