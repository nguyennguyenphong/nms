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
        int $team_id,
        ?int $event_id,
        int $buddhist_id,
        string $task_description,
        Carbon $shift_start,
        Carbon $shift_end,
        string $status,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->teamId = $team_id;
        $this->eventId = $event_id;
        $this->buddhistId = $buddhist_id;
        $this->taskDescription = $task_description;
        $this->shiftStart = $shift_start;
        $this->shiftEnd = $shift_end;
        $this->status = $status;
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
        ?int $team_id,
        ?int $event_id,
        ?int $buddhist_id,
        ?string $task_description,
        ?Carbon $shift_start,
        ?Carbon $shift_end,
        ?string $status,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (int) ($team_id ?? 0),
            $event_id,
            (int) ($buddhist_id ?? 0),
            (string) ($task_description ?? ''),
            $shift_start ?? Carbon::now(),
            $shift_end ?? Carbon::now(),
            (string) ($status ?? ''),
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?int $team_id,
        ?int $event_id,
        ?int $buddhist_id,
        ?string $task_description,
        ?Carbon $shift_start,
        ?Carbon $shift_end,
        ?string $status,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (int) ($team_id ?? 0),
            $event_id,
            (int) ($buddhist_id ?? 0),
            (string) ($task_description ?? ''),
            $shift_start ?? Carbon::now(),
            $shift_end ?? Carbon::now(),
            (string) ($status ?? ''),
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
            team_id: (int) ($attributes['team_id'] ?? 0),
            event_id: self::parseNullableInt($attributes['event_id'] ?? null),
            buddhist_id: (int) ($attributes['buddhist_id'] ?? 0),
            task_description: (string) ($attributes['task_description'] ?? ''),
            shift_start: self::parseNullableCarbon($attributes['shift_start'] ?? null) ?? Carbon::now(),
            shift_end: self::parseNullableCarbon($attributes['shift_end'] ?? null) ?? Carbon::now(),
            status: (string) ($attributes['status'] ?? ''),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
