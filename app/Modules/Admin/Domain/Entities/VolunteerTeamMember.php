<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class VolunteerTeamMember
{
    private ?int $id;

    private ?int $team_id;

    private ?int $buddhist_id;

    private ?Carbon $joined_at;

    private ?Carbon $left_at;

    private ?int $is_active;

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
        ?int $team_id,
        ?int $buddhist_id,
        ?Carbon $joined_at,
        ?Carbon $left_at,
        ?int $is_active,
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
        $this->team_id = $team_id;
        $this->buddhist_id = $buddhist_id;
        $this->joined_at = $joined_at;
        $this->left_at = $left_at;
        $this->is_active = $is_active;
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
        ?int $team_id,
        ?int $buddhist_id,
        ?Carbon $joined_at,
        ?Carbon $left_at,
        ?int $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $team_id,
            $buddhist_id,
            $joined_at,
            $left_at,
            $is_active,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?int $team_id,
        ?int $buddhist_id,
        ?Carbon $joined_at,
        ?Carbon $left_at,
        ?int $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $team_id,
            $buddhist_id,
            $joined_at,
            $left_at,
            $is_active,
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

    public function getTeamId(): ?int
    {
        return $this->team_id;
    }

    public function getBuddhistId(): ?int
    {
        return $this->buddhist_id;
    }

    public function getJoinedAt(): ?Carbon
    {
        return $this->joined_at;
    }

    public function getLeftAt(): ?Carbon
    {
        return $this->left_at;
    }

    public function getIsActive(): ?int
    {
        return $this->is_active;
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
