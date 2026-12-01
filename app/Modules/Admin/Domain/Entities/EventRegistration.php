<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class EventRegistration
{
    private ?int $id;

    private ?string $code;

    private ?string $registrable_type;

    private ?int $registrable_id;

    private ?int $buddhist_id;

    private ?string $full_name;

    private ?string $phone;

    private ?string $email;

    private ?int $number_of_guests;

    private ?string $special_request;

    private ?string $status;

    private ?int $approved_by;

    private ?Carbon $approved_at;

    private ?Carbon $checked_in_at;

    private ?int $payment_required;

    private ?int $donation_id;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    public function __construct(
        ?int $id,
        ?string $code,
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
        ?int $payment_required,
        ?int $donation_id,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->registrable_type = $registrable_type;
        $this->registrable_id = $registrable_id;
        $this->buddhist_id = $buddhist_id;
        $this->full_name = $full_name;
        $this->phone = $phone;
        $this->email = $email;
        $this->number_of_guests = $number_of_guests;
        $this->special_request = $special_request;
        $this->status = $status;
        $this->approved_by = $approved_by;
        $this->approved_at = $approved_at;
        $this->checked_in_at = $checked_in_at;
        $this->payment_required = $payment_required;
        $this->donation_id = $donation_id;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
    }

    public static function create(
        ?string $code,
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
        ?int $payment_required,
        ?int $donation_id,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $registrable_type,
            $registrable_id,
            $buddhist_id,
            $full_name,
            $phone,
            $email,
            $number_of_guests,
            $special_request,
            $status,
            $approved_by,
            $approved_at,
            $checked_in_at,
            $payment_required,
            $donation_id,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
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
        ?int $payment_required,
        ?int $donation_id,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $registrable_type,
            $registrable_id,
            $buddhist_id,
            $full_name,
            $phone,
            $email,
            $number_of_guests,
            $special_request,
            $status,
            $approved_by,
            $approved_at,
            $checked_in_at,
            $payment_required,
            $donation_id,
            null,
            null,
            null,
            null,
            $updated_by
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

    public function getRegistrableType(): ?string
    {
        return $this->registrable_type;
    }

    public function getRegistrableId(): ?int
    {
        return $this->registrable_id;
    }

    public function getBuddhistId(): ?int
    {
        return $this->buddhist_id;
    }

    public function getFullName(): ?string
    {
        return $this->full_name;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getNumberOfGuests(): ?int
    {
        return $this->number_of_guests;
    }

    public function getSpecialRequest(): ?string
    {
        return $this->special_request;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getApprovedBy(): ?int
    {
        return $this->approved_by;
    }

    public function getApprovedAt(): ?Carbon
    {
        return $this->approved_at;
    }

    public function getCheckedInAt(): ?Carbon
    {
        return $this->checked_in_at;
    }

    public function getPaymentRequired(): ?int
    {
        return $this->payment_required;
    }

    public function getDonationId(): ?int
    {
        return $this->donation_id;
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
}
