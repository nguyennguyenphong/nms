<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class EventRegistration extends BaseEntity
{
    use HasAuditMetadata;

    private string $registrableType;

    private int $registrableId;

    private ?int $buddhistId;

    private string $fullName;

    private string $phone;

    private ?string $email;

    private int $numberOfGuests;

    private ?string $specialRequest;

    private string $status;

    private ?int $approvedBy;

    private ?Carbon $approvedAt;

    private ?Carbon $checkedInAt;

    private bool $paymentRequired;

    private ?int $donationId;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $registrable_type,
        int $registrable_id,
        ?int $buddhist_id,
        string $full_name,
        string $phone,
        ?string $email,
        int $number_of_guests,
        ?string $special_request,
        string $status,
        ?int $approved_by,
        ?Carbon $approved_at,
        ?Carbon $checked_in_at,
        bool $payment_required,
        ?int $donation_id,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->registrableType = $registrable_type;
        $this->registrableId = $registrable_id;
        $this->buddhistId = $buddhist_id;
        $this->fullName = $full_name;
        $this->phone = $phone;
        $this->email = $email;
        $this->numberOfGuests = $number_of_guests;
        $this->specialRequest = $special_request;
        $this->status = $status;
        $this->approvedBy = $approved_by;
        $this->approvedAt = $approved_at;
        $this->checkedInAt = $checked_in_at;
        $this->paymentRequired = $payment_required;
        $this->donationId = $donation_id;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    public static function create(
        ?string $registrable_type,
        ?int $registrable_id,
        ?int $buddhist_id,
        ?string $full_name,
        ?string $phone,
        ?string $email,
        ?int $number_of_guests,
        ?string $special_request,
        ?string $status,
        ?int $approved_by,
        ?Carbon $approved_at,
        ?Carbon $checked_in_at,
        ?bool $payment_required,
        ?int $donation_id,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) $registrable_type,
            (int) $registrable_id,
            $buddhist_id,
            (string) $full_name,
            (string) $phone,
            $email,
            (int) $number_of_guests,
            $special_request,
            (string) $status,
            $approved_by,
            $approved_at,
            $checked_in_at,
            (bool) $payment_required,
            $donation_id,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $registrable_type,
        ?int $registrable_id,
        ?int $buddhist_id,
        ?string $full_name,
        ?string $phone,
        ?string $email,
        ?int $number_of_guests,
        ?string $special_request,
        ?string $status,
        ?int $approved_by,
        ?Carbon $approved_at,
        ?Carbon $checked_in_at,
        ?bool $payment_required,
        ?int $donation_id,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) $registrable_type,
            (int) $registrable_id,
            $buddhist_id,
            (string) $full_name,
            (string) $phone,
            $email,
            (int) $number_of_guests,
            $special_request,
            (string) $status,
            $approved_by,
            $approved_at,
            $checked_in_at,
            (bool) $payment_required,
            $donation_id,
            null,
            null,
            null,
            null,
            $updated_by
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
            registrable_type: (string) ($attributes['registrable_type'] ?? ''),
            registrable_id: (int) ($attributes['registrable_id'] ?? 0),
            buddhist_id: self::parseNullableInt($attributes['buddhist_id'] ?? null),
            full_name: (string) ($attributes['full_name'] ?? ''),
            phone: (string) ($attributes['phone'] ?? ''),
            email: self::normalizeNullableString($attributes['email'] ?? null),
            number_of_guests: (int) ($attributes['number_of_guests'] ?? 1),
            special_request: self::normalizeNullableString($attributes['special_request'] ?? null),
            status: (string) ($attributes['status'] ?? ''),
            approved_by: self::parseNullableInt($attributes['approved_by'] ?? null),
            approved_at: self::parseNullableCarbon($attributes['approved_at'] ?? null),
            checked_in_at: self::parseNullableCarbon($attributes['checked_in_at'] ?? null),
            payment_required: (bool) ($attributes['payment_required'] ?? false),
            donation_id: self::parseNullableInt($attributes['donation_id'] ?? null),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
            updated_name: self::normalizeNullableString($attributes['updated_name'] ?? null),
        );
    }

    public function getRegistrableType(): string
    {
        return $this->registrableType;
    }

    public function getRegistrableId(): int
    {
        return $this->registrableId;
    }

    public function getBuddhistId(): ?int
    {
        return $this->buddhistId;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getNumberOfGuests(): int
    {
        return $this->numberOfGuests;
    }

    public function getSpecialRequest(): ?string
    {
        return $this->specialRequest;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getApprovedBy(): ?int
    {
        return $this->approvedBy;
    }

    public function getApprovedAt(): ?Carbon
    {
        return $this->approvedAt;
    }

    public function getCheckedInAt(): ?Carbon
    {
        return $this->checkedInAt;
    }

    public function getPaymentRequired(): bool
    {
        return $this->paymentRequired;
    }

    public function getDonationId(): ?int
    {
        return $this->donationId;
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
}
