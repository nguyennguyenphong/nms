<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a volunteer shift assignment.
 */
class VolunteerAssignment extends BaseEntity
{
    use HasAuditMetadata;

    private int $teamId;

    private ?int $eventId;

    private int $buddhistId;

    private string $taskDescription;

    private Carbon $shiftStart;

    private Carbon $shiftEnd;

    private string $status;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        int $teamId,
        ?int $eventId,
        int $buddhistId,
        string $taskDescription,
        Carbon $shiftStart,
        Carbon $shiftEnd,
        string $status,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->teamId = $teamId;
        $this->eventId = $eventId;
        $this->buddhistId = $buddhistId;
        $this->taskDescription = $taskDescription;
        $this->shiftStart = $shiftStart;
        $this->shiftEnd = $shiftEnd;
        $this->status = $status;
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
        ?int $teamId,
        ?int $eventId,
        ?int $buddhistId,
        ?string $taskDescription,
        ?Carbon $shiftStart,
        ?Carbon $shiftEnd,
        ?string $status,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (int) ($teamId ?? 0),
            $eventId,
            (int) ($buddhistId ?? 0),
            (string) ($taskDescription ?? ''),
            $shiftStart ?? Carbon::now(),
            $shiftEnd ?? Carbon::now(),
            (string) ($status ?? ''),
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $teamId,
        ?int $eventId,
        ?int $buddhistId,
        ?string $taskDescription,
        ?Carbon $shiftStart,
        ?Carbon $shiftEnd,
        ?string $status,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (int) ($teamId ?? 0),
            $eventId,
            (int) ($buddhistId ?? 0),
            (string) ($taskDescription ?? ''),
            $shiftStart ?? Carbon::now(),
            $shiftEnd ?? Carbon::now(),
            (string) ($status ?? ''),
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
            teamId: (int) ($attributes['team_id'] ?? 0),
            eventId: self::parseNullableInt($attributes['event_id'] ?? null),
            buddhistId: (int) ($attributes['buddhist_id'] ?? 0),
            taskDescription: (string) ($attributes['task_description'] ?? ''),
            shiftStart: self::parseNullableCarbon($attributes['shift_start'] ?? null) ?? Carbon::now(),
            shiftEnd: self::parseNullableCarbon($attributes['shift_end'] ?? null) ?? Carbon::now(),
            status: (string) ($attributes['status'] ?? ''),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getTeamId(): int
    {
        return $this->teamId;
    }

    public function getEventId(): ?int
    {
        return $this->eventId;
    }

    public function getBuddhistId(): int
    {
        return $this->buddhistId;
    }

    public function getTaskDescription(): string
    {
        return $this->taskDescription;
    }

    public function getShiftStart(): Carbon
    {
        return $this->shiftStart;
    }

    public function getShiftEnd(): Carbon
    {
        return $this->shiftEnd;
    }

    public function getStatus(): string
    {
        return $this->status;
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
