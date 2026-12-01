<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class VolunteerTeam
{
    private ?int $id;


    private ?string $team_name;

    private ?string $description;

    private ?int $leader_id;

    private ?int $is_active;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;


    private ?string $updated_name;


    public function __construct(
        ?int $id,
        ?string $team_name,
        ?string $description,
        ?int $leader_id,
        ?int $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->team_name = $team_name;
        $this->description = $description;
        $this->leader_id = $leader_id;
        $this->is_active = $is_active;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
    }

    public static function create(
        ?string $team_name,
        ?string $description,
        ?int $leader_id,
        ?int $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $team_name,
            $description,
            $leader_id,
            $is_active,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?string $team_name,
        ?string $description,
        ?int $leader_id,
        ?int $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $team_name,
            $description,
            $leader_id,
            $is_active,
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

    public function getTeamName(): ?string
    {
        return $this->team_name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getLeaderId(): ?int
    {
        return $this->leader_id;
    }

    public function getIsActive(): ?int
    {
        return $this->is_active;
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

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

}
