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
        string $tabletType,
        ?int $registrantBuddhistId,
        string $subjectName,
        ?string $dharmaName,
        ?Carbon $dateOfBirth,
        ?Carbon $dateOfDeath,
        ?string $relationship,
        ?string $locationInHall,
        Carbon $startDate,
        ?Carbon $endDate,
        ?int $feeDonationId,
        string $status,
        ?string $note,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->tabletType = $tabletType;
        $this->registrantBuddhistId = $registrantBuddhistId;
        $this->subjectName = $subjectName;
        $this->dharmaName = $dharmaName;
        $this->dateOfBirth = $dateOfBirth;
        $this->dateOfDeath = $dateOfDeath;
        $this->relationship = $relationship;
        $this->locationInHall = $locationInHall;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->feeDonationId = $feeDonationId;
        $this->status = $status;
        $this->note = $note;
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
        ?string $tabletType,
        ?int $registrantBuddhistId,
        ?string $subjectName,
        ?string $dharmaName,
        ?Carbon $dateOfBirth,
        ?Carbon $dateOfDeath,
        ?string $relationship,
        ?string $locationInHall,
        ?Carbon $startDate,
        ?Carbon $endDate,
        ?int $feeDonationId,
        ?string $status,
        ?string $note,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) ($tabletType ?? ''),
            $registrantBuddhistId,
            (string) ($subjectName ?? ''),
            $dharmaName,
            $dateOfBirth,
            $dateOfDeath,
            $relationship,
            $locationInHall,
            $startDate ?? Carbon::now(),
            $endDate,
            $feeDonationId,
            (string) ($status ?? ''),
            $note,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $tabletType,
        ?int $registrantBuddhistId,
        ?string $subjectName,
        ?string $dharmaName,
        ?Carbon $dateOfBirth,
        ?Carbon $dateOfDeath,
        ?string $relationship,
        ?string $locationInHall,
        ?Carbon $startDate,
        ?Carbon $endDate,
        ?int $feeDonationId,
        ?string $status,
        ?string $note,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) ($tabletType ?? ''),
            $registrantBuddhistId,
            (string) ($subjectName ?? ''),
            $dharmaName,
            $dateOfBirth,
            $dateOfDeath,
            $relationship,
            $locationInHall,
            $startDate ?? Carbon::now(),
            $endDate,
            $feeDonationId,
            (string) ($status ?? ''),
            $note,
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
        $audit = AuditMetadata::fromArray($attributes);

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            tabletType: (string) ($attributes['tablet_type'] ?? ''),
            registrantBuddhistId: self::parseNullableInt($attributes['registrant_buddhist_id'] ?? null),
            subjectName: (string) ($attributes['subject_name'] ?? ''),
            dharmaName: isset($attributes['dharma_name']) ? (string) $attributes['dharma_name'] : null,
            dateOfBirth: self::parseNullableCarbon($attributes['date_of_birth'] ?? null),
            dateOfDeath: self::parseNullableCarbon($attributes['date_of_death'] ?? null),
            relationship: isset($attributes['relationship']) ? (string) $attributes['relationship'] : null,
            locationInHall: isset($attributes['location_in_hall']) ? (string) $attributes['location_in_hall'] : null,
            startDate: self::parseNullableCarbon($attributes['start_date'] ?? null) ?? Carbon::now(),
            endDate: self::parseNullableCarbon($attributes['end_date'] ?? null),
            feeDonationId: self::parseNullableInt($attributes['fee_donation_id'] ?? null),
            status: (string) ($attributes['status'] ?? ''),
            note: isset($attributes['note']) ? (string) $attributes['note'] : null,
            deletedAt: $audit->getDeletedAt(),
            createdAt: $audit->getCreatedAt(),
            updatedAt: $audit->getUpdatedAt(),
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
