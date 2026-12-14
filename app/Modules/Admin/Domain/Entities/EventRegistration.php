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
        string $registrableType,
        int $registrableId,
        ?int $buddhistId,
        string $fullName,
        string $phone,
        ?string $email,
        int $numberOfGuests,
        ?string $specialRequest,
        string $status,
        ?int $approvedBy,
        ?Carbon $approvedAt,
        ?Carbon $checkedInAt,
        bool $paymentRequired,
        ?int $donationId,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->registrableType = $registrableType;
        $this->registrableId = $registrableId;
        $this->buddhistId = $buddhistId;
        $this->fullName = $fullName;
        $this->phone = $phone;
        $this->email = $email;
        $this->numberOfGuests = $numberOfGuests;
        $this->specialRequest = $specialRequest;
        $this->status = $status;
        $this->approvedBy = $approvedBy;
        $this->approvedAt = $approvedAt;
        $this->checkedInAt = $checkedInAt;
        $this->paymentRequired = $paymentRequired;
        $this->donationId = $donationId;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?string $registrableType,
        ?int $registrableId,
        ?int $buddhistId,
        ?string $fullName,
        ?string $phone,
        ?string $email,
        ?int $numberOfGuests,
        ?string $specialRequest,
        ?string $status,
        ?int $approvedBy,
        ?Carbon $approvedAt,
        ?Carbon $checkedInAt,
        ?bool $paymentRequired,
        ?int $donationId,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) $registrableType,
            (int) $registrableId,
            $buddhistId,
            (string) $fullName,
            (string) $phone,
            $email,
            (int) $numberOfGuests,
            $specialRequest,
            (string) $status,
            $approvedBy,
            $approvedAt,
            $checkedInAt,
            (bool) $paymentRequired,
            $donationId,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $registrableType,
        ?int $registrableId,
        ?int $buddhistId,
        ?string $fullName,
        ?string $phone,
        ?string $email,
        ?int $numberOfGuests,
        ?string $specialRequest,
        ?string $status,
        ?int $approvedBy,
        ?Carbon $approvedAt,
        ?Carbon $checkedInAt,
        ?bool $paymentRequired,
        ?int $donationId,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) $registrableType,
            (int) $registrableId,
            $buddhistId,
            (string) $fullName,
            (string) $phone,
            $email,
            (int) $numberOfGuests,
            $specialRequest,
            (string) $status,
            $approvedBy,
            $approvedAt,
            $checkedInAt,
            (bool) $paymentRequired,
            $donationId,
            null,
            null,
            null,
            null,
            $updatedBy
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
            registrableType: (string) ($attributes['registrable_type'] ?? ''),
            registrableId: (int) ($attributes['registrable_id'] ?? 0),
            buddhistId: self::parseNullableInt($attributes['buddhist_id'] ?? null),
            fullName: (string) ($attributes['full_name'] ?? ''),
            phone: (string) ($attributes['phone'] ?? ''),
            email: self::normalizeNullableString($attributes['email'] ?? null),
            numberOfGuests: (int) ($attributes['number_of_guests'] ?? 1),
            specialRequest: self::normalizeNullableString($attributes['special_request'] ?? null),
            status: (string) ($attributes['status'] ?? ''),
            approvedBy: self::parseNullableInt($attributes['approved_by'] ?? null),
            approvedAt: self::parseNullableCarbon($attributes['approved_at'] ?? null),
            checkedInAt: self::parseNullableCarbon($attributes['checked_in_at'] ?? null),
            paymentRequired: (bool) ($attributes['payment_required'] ?? false),
            donationId: self::parseNullableInt($attributes['donation_id'] ?? null),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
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
