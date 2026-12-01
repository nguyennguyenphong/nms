<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class MemorialTablet
{
    private ?int $id;

    private ?string $code;

    private ?string $tablet_type;

    private ?int $registrant_buddhist_id;

    private ?string $subject_name;

    private ?string $dharma_name;

    private ?Carbon $date_of_birth;

    private ?Carbon $date_of_death;

    private ?string $relationship;

    private ?string $location_in_hall;

    private ?Carbon $start_date;

    private ?Carbon $end_date;

    private ?int $fee_donation_id;

    private ?string $status;

    private ?string $note;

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
        ?string $tablet_type,
        ?int $registrant_buddhist_id,
        ?string $subject_name,
        ?string $dharma_name,
        ?Carbon $date_of_birth,
        ?Carbon $date_of_death,
        ?string $relationship,
        ?string $location_in_hall,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?int $fee_donation_id,
        ?string $status,
        ?string $note,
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
        $this->tablet_type = $tablet_type;
        $this->registrant_buddhist_id = $registrant_buddhist_id;
        $this->subject_name = $subject_name;
        $this->dharma_name = $dharma_name;
        $this->date_of_birth = $date_of_birth;
        $this->date_of_death = $date_of_death;
        $this->relationship = $relationship;
        $this->location_in_hall = $location_in_hall;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->fee_donation_id = $fee_donation_id;
        $this->status = $status;
        $this->note = $note;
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
        ?string $tablet_type,
        ?int $registrant_buddhist_id,
        ?string $subject_name,
        ?string $dharma_name,
        ?Carbon $date_of_birth,
        ?Carbon $date_of_death,
        ?string $relationship,
        ?string $location_in_hall,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?int $fee_donation_id,
        ?string $status,
        ?string $note,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $tablet_type,
            $registrant_buddhist_id,
            $subject_name,
            $dharma_name,
            $date_of_birth,
            $date_of_death,
            $relationship,
            $location_in_hall,
            $start_date,
            $end_date,
            $fee_donation_id,
            $status,
            $note,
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
        ?string $tablet_type,
        ?int $registrant_buddhist_id,
        ?string $subject_name,
        ?string $dharma_name,
        ?Carbon $date_of_birth,
        ?Carbon $date_of_death,
        ?string $relationship,
        ?string $location_in_hall,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?int $fee_donation_id,
        ?string $status,
        ?string $note,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $tablet_type,
            $registrant_buddhist_id,
            $subject_name,
            $dharma_name,
            $date_of_birth,
            $date_of_death,
            $relationship,
            $location_in_hall,
            $start_date,
            $end_date,
            $fee_donation_id,
            $status,
            $note,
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

    public function getTabletType(): ?string
    {
        return $this->tablet_type;
    }

    public function getRegistrantBuddhistId(): ?int
    {
        return $this->registrant_buddhist_id;
    }

    public function getSubjectName(): ?string
    {
        return $this->subject_name;
    }

    public function getDharmaName(): ?string
    {
        return $this->dharma_name;
    }

    public function getDateOfBirth(): ?Carbon
    {
        return $this->date_of_birth;
    }

    public function getDateOfDeath(): ?Carbon
    {
        return $this->date_of_death;
    }

    public function getRelationship(): ?string
    {
        return $this->relationship;
    }

    public function getLocationInHall(): ?string
    {
        return $this->location_in_hall;
    }

    public function getStartDate(): ?Carbon
    {
        return $this->start_date;
    }

    public function getEndDate(): ?Carbon
    {
        return $this->end_date;
    }

    public function getFeeDonationId(): ?int
    {
        return $this->fee_donation_id;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getNote(): ?string
    {
        return $this->note;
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
