<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a memorial tablet.
 */
class MemorialTablet extends BaseEntity
{
    use HasAuditMetadata;

    private string $tabletType;

    private ?int $registrantBuddhistId;

    private string $subjectName;

    private ?string $dharmaName;

    private ?Carbon $dateOfBirth;

    private ?Carbon $dateOfDeath;

    private ?string $relationship;

    private ?string $locationInHall;

    private Carbon $startDate;

    private ?Carbon $endDate;

    private ?int $feeDonationId;

    private string $status;

    private ?string $note;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $tablet_type,
        ?int $registrant_buddhist_id,
        string $subject_name,
        ?string $dharma_name,
        ?Carbon $date_of_birth,
        ?Carbon $date_of_death,
        ?string $relationship,
        ?string $location_in_hall,
        Carbon $start_date,
        ?Carbon $end_date,
        ?int $fee_donation_id,
        string $status,
        ?string $note,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->tabletType = $tablet_type;
        $this->registrantBuddhistId = $registrant_buddhist_id;
        $this->subjectName = $subject_name;
        $this->dharmaName = $dharma_name;
        $this->dateOfBirth = $date_of_birth;
        $this->dateOfDeath = $date_of_death;
        $this->relationship = $relationship;
        $this->locationInHall = $location_in_hall;
        $this->startDate = $start_date;
        $this->endDate = $end_date;
        $this->feeDonationId = $fee_donation_id;
        $this->status = $status;
        $this->note = $note;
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
            (string) ($tablet_type ?? ''),
            $registrant_buddhist_id,
            (string) ($subject_name ?? ''),
            $dharma_name,
            $date_of_birth,
            $date_of_death,
            $relationship,
            $location_in_hall,
            $start_date ?? Carbon::now(),
            $end_date,
            $fee_donation_id,
            (string) ($status ?? ''),
            $note,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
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
            (string) ($tablet_type ?? ''),
            $registrant_buddhist_id,
            (string) ($subject_name ?? ''),
            $dharma_name,
            $date_of_birth,
            $date_of_death,
            $relationship,
            $location_in_hall,
            $start_date ?? Carbon::now(),
            $end_date,
            $fee_donation_id,
            (string) ($status ?? ''),
            $note,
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
        $audit = AuditMetadata::fromArray($attributes);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            tablet_type: (string) ($attributes['tablet_type'] ?? ''),
            registrant_buddhist_id: self::parseNullableInt($attributes['registrant_buddhist_id'] ?? null),
            subject_name: (string) ($attributes['subject_name'] ?? ''),
            dharma_name: isset($attributes['dharma_name']) ? (string) $attributes['dharma_name'] : null,
            date_of_birth: self::parseNullableCarbon($attributes['date_of_birth'] ?? null),
            date_of_death: self::parseNullableCarbon($attributes['date_of_death'] ?? null),
            relationship: isset($attributes['relationship']) ? (string) $attributes['relationship'] : null,
            location_in_hall: isset($attributes['location_in_hall']) ? (string) $attributes['location_in_hall'] : null,
            start_date: self::parseNullableCarbon($attributes['start_date'] ?? null) ?? Carbon::now(),
            end_date: self::parseNullableCarbon($attributes['end_date'] ?? null),
            fee_donation_id: self::parseNullableInt($attributes['fee_donation_id'] ?? null),
            status: (string) ($attributes['status'] ?? ''),
            note: isset($attributes['note']) ? (string) $attributes['note'] : null,
            deleted_at: $audit->getDeletedAt(),
            created_at: $audit->getCreatedAt(),
            updated_at: $audit->getUpdatedAt(),
            created_by: $audit->getCreatedBy(),
            updated_by: $audit->getUpdatedBy(),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getTabletType(): string
    {
        return $this->tabletType;
    }

    public function getRegistrantBuddhistId(): ?int
    {
        return $this->registrantBuddhistId;
    }

    public function getSubjectName(): string
    {
        return $this->subjectName;
    }

    public function getDharmaName(): ?string
    {
        return $this->dharmaName;
    }

    public function getDateOfBirth(): ?Carbon
    {
        return $this->dateOfBirth;
    }

    public function getDateOfDeath(): ?Carbon
    {
        return $this->dateOfDeath;
    }

    public function getRelationship(): ?string
    {
        return $this->relationship;
    }

    public function getLocationInHall(): ?string
    {
        return $this->locationInHall;
    }

    public function getStartDate(): Carbon
    {
        return $this->startDate;
    }

    public function getEndDate(): ?Carbon
    {
        return $this->endDate;
    }

    public function getFeeDonationId(): ?int
    {
        return $this->feeDonationId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getNote(): ?string
    {
        return $this->note;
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
