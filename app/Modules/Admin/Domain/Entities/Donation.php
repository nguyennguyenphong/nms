<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

/**
 * Domain Entity representing a Donation record in the administrative domain.
 */
class Donation
{
    private ?int $id;

    private ?string $code;

    private ?int $fund_id;

    private ?int $buddhist_id;

    private ?string $donor_name;

    private ?string $donor_phone;

    private ?string $donor_email;

    private ?int $is_anonymous;

    private ?int $amount;

    private ?string $currency;

    private ?string $payment_method;

    private ?string $payment_reference;

    private ?string $dedication_note;

    private ?int $related_event_id;

    private ?int $charity_activity_id;

    private ?string $status;

    private ?Carbon $confirmed_at;

    private ?int $confirmed_by;

    private ?int $receipt_issued;

    private ?string $receipt_url;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    private ?string $fund_name;

    private ?string $buddhist_name;

    private ?string $buddhist_phap_danh;

    private ?string $event_title;

    private ?string $charity_activity_title;

    public function __construct(
        ?int $id,
        ?string $code,
        ?int $fund_id,
        ?int $buddhist_id,
        ?string $donor_name,
        ?string $donor_phone,
        ?string $donor_email,
        ?int $is_anonymous,
        ?int $amount,
        ?string $currency,
        ?string $payment_method,
        ?string $payment_reference,
        ?string $dedication_note,
        ?int $related_event_id,
        ?string $status,
        ?Carbon $confirmed_at,
        ?int $confirmed_by,
        ?int $receipt_issued,
        ?string $receipt_url,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null,
        ?string $fund_name = null,
        ?string $buddhist_name = null,
        ?int $charity_activity_id = null,
        ?string $buddhist_phap_danh = null,
        ?string $event_title = null,
        ?string $charity_activity_title = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->fund_id = $fund_id;
        $this->buddhist_id = $buddhist_id;
        $this->donor_name = $donor_name;
        $this->donor_phone = $donor_phone;
        $this->donor_email = $donor_email;
        $this->is_anonymous = $is_anonymous;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->payment_method = $payment_method;
        $this->payment_reference = $payment_reference;
        $this->dedication_note = $dedication_note;
        $this->related_event_id = $related_event_id;
        $this->charity_activity_id = $charity_activity_id;
        $this->status = $status;
        $this->confirmed_at = $confirmed_at;
        $this->confirmed_by = $confirmed_by;
        $this->receipt_issued = $receipt_issued;
        $this->receipt_url = $receipt_url;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
        $this->fund_name = $fund_name;
        $this->buddhist_name = $buddhist_name;
        $this->buddhist_phap_danh = $buddhist_phap_danh;
        $this->event_title = $event_title;
        $this->charity_activity_title = $charity_activity_title;
    }

    /**
     * Validate business constraints before entity creation or mutation.
     * Only donor_name and amount are required.
     *
     * @throws BusinessException
     */
    private static function validateBusinessLogic(
        ?int &$fund_id,
        ?string &$donor_name,
        ?int $is_anonymous,
        ?int $amount,
        ?string &$payment_method,
        ?string &$status
    ): void {
        // Fallback to default fund (1) if not explicitly provided
        if (empty($fund_id) || $fund_id <= 0) {
            $fund_id = 1;
        }

        // Donor name is strictly required
        if (empty($donor_name) || mb_strlen(trim((string) $donor_name)) < 2) {
            throw new BusinessException('Họ tên người cúng dường không được để trống và phải từ 2 ký tự trở lên');
        }

        // Amount is strictly required (min 1,000 VND)
        if ($amount === null || $amount < 1000) {
            throw new BusinessException('Số tiền cúng dường tối thiểu là 1.000 VNĐ');
        }

        // Default to cash if payment method is omitted
        if (empty($payment_method)) {
            $payment_method = 'cash';
        }

        // Default to pending if status is omitted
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
        ?string $code,
        ?int $fund_id,
        ?int $buddhist_id,
        ?string $donor_name,
        ?string $donor_phone,
        ?string $donor_email,
        ?int $is_anonymous,
        ?int $amount,
        ?string $currency,
        ?string $payment_method,
        ?string $payment_reference,
        ?string $dedication_note,
        ?int $related_event_id,
        ?string $status,
        ?Carbon $confirmed_at,
        ?int $confirmed_by,
        ?int $receipt_issued,
        ?string $receipt_url,
        ?int $created_by,
        ?int $updated_by,
        ?int $charity_activity_id = null
    ): self {
        self::validateBusinessLogic($fund_id, $donor_name, $is_anonymous, $amount, $payment_method, $status);

        return new self(
            id: 0,
            code: $code,
            fund_id: $fund_id,
            buddhist_id: $buddhist_id,
            donor_name: $donor_name ?: 'Phật tử ẩn danh',
            donor_phone: $donor_phone,
            donor_email: $donor_email,
            is_anonymous: $is_anonymous ?? 0,
            amount: $amount,
            currency: $currency ?? 'VND',
            payment_method: $payment_method ?: 'cash',
            payment_reference: $payment_reference,
            dedication_note: $dedication_note,
            related_event_id: $related_event_id,
            status: $status ?: DonationStatus::PENDING->value,
            confirmed_at: $confirmed_at,
            confirmed_by: $confirmed_by,
            receipt_issued: $receipt_issued ?? 0,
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
        ?int $id,
        ?string $code,
        ?int $fund_id,
        ?int $buddhist_id,
        ?string $donor_name,
        ?string $donor_phone,
        ?string $donor_email,
        ?int $is_anonymous,
        ?int $amount,
        ?string $currency,
        ?string $payment_method,
        ?string $payment_reference,
        ?string $dedication_note,
        ?int $related_event_id,
        ?string $status,
        ?Carbon $confirmed_at,
        ?int $confirmed_by,
        ?int $receipt_issued,
        ?string $receipt_url,
        int $version,
        ?int $updated_by,
        ?int $charity_activity_id = null
    ): self {
        self::validateBusinessLogic($fund_id, $donor_name, $is_anonymous, $amount, $payment_method, $status);

        return new self(
            id: $id,
            code: $code,
            fund_id: $fund_id,
            buddhist_id: $buddhist_id,
            donor_name: $donor_name ?: 'Phật tử ẩn danh',
            donor_phone: $donor_phone,
            donor_email: $donor_email,
            is_anonymous: $is_anonymous ?? 0,
            amount: $amount,
            currency: $currency ?? 'VND',
            payment_method: $payment_method ?: 'cash',
            payment_reference: $payment_reference,
            dedication_note: $dedication_note,
            related_event_id: $related_event_id,
            status: $status ?: DonationStatus::PENDING->value,
            confirmed_at: $confirmed_at,
            confirmed_by: $confirmed_by,
            receipt_issued: $receipt_issued ?? 0,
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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getFundId(): ?int
    {
        return $this->fund_id;
    }

    public function getBuddhistId(): ?int
    {
        return $this->buddhist_id;
    }

    public function getDonorName(): ?string
    {
        return $this->donor_name;
    }

    public function getDonorPhone(): ?string
    {
        return $this->donor_phone;
    }

    public function getDonorEmail(): ?string
    {
        return $this->donor_email;
    }

    public function getIsAnonymous(): ?int
    {
        return $this->is_anonymous;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function getPaymentMethod(): ?string
    {
        return $this->payment_method;
    }

    public function getPaymentReference(): ?string
    {
        return $this->payment_reference;
    }

    public function getDedicationNote(): ?string
    {
        return $this->dedication_note;
    }

    public function getRelatedEventId(): ?int
    {
        return $this->related_event_id;
    }

    public function getCharityActivityId(): ?int
    {
        return $this->charity_activity_id;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getConfirmedAt(): ?Carbon
    {
        return $this->confirmed_at;
    }

    public function getConfirmedBy(): ?int
    {
        return $this->confirmed_by;
    }

    public function getReceiptIssued(): ?int
    {
        return $this->receipt_issued;
    }

    public function getReceiptUrl(): ?string
    {
        return $this->receipt_url;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }

    public function getFundName(): ?string
    {
        return $this->fund_name;
    }

    public function getBuddhistName(): ?string
    {
        return $this->buddhist_name;
    }

    public function getBuddhistPhapDanh(): ?string
    {
        return $this->buddhist_phap_danh;
    }

    public function getEventTitle(): ?string
    {
        return $this->event_title;
    }

    public function getCharityActivityTitle(): ?string
    {
        return $this->charity_activity_title;
    }
}
