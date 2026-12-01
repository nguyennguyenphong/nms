<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class VolunteerAssignment
{
    private ?int $id;

    private ?string $code;

    private ?int $team_id;

    private ?int $event_id;

    private ?int $buddhist_id;

    private ?string $task_description;

    private ?Carbon $shift_start;

    private ?Carbon $shift_end;

    private ?string $status;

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
        ?int $team_id,
        ?int $event_id,
        ?int $buddhist_id,
        ?string $task_description,
        ?Carbon $shift_start,
        ?Carbon $shift_end,
        ?string $status,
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
        $this->team_id = $team_id;
        $this->event_id = $event_id;
        $this->buddhist_id = $buddhist_id;
        $this->task_description = $task_description;
        $this->shift_start = $shift_start;
        $this->shift_end = $shift_end;
        $this->status = $status;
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
            $code,
            $team_id,
            $event_id,
            $buddhist_id,
            $task_description,
            $shift_start,
            $shift_end,
            $status,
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
            $code,
            $team_id,
            $event_id,
            $buddhist_id,
            $task_description,
            $shift_start,
            $shift_end,
            $status,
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

    public function getTeamId(): ?int
    {
        return $this->team_id;
    }

    public function getEventId(): ?int
    {
        return $this->event_id;
    }

    public function getBuddhistId(): ?int
    {
        return $this->buddhist_id;
    }

    public function getTaskDescription(): ?string
    {
        return $this->task_description;
    }

    public function getShiftStart(): ?Carbon
    {
        return $this->shift_start;
    }

    public function getShiftEnd(): ?Carbon
    {
        return $this->shift_end;
    }

    public function getStatus(): ?string
    {
        return $this->status;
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
