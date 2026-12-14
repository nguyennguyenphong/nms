<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a volunteer team.
 */
class VolunteerTeam extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private string $teamName;

    private ?string $description;

    private ?int $leaderId;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $team_name,
        ?string $description,
        ?int $leader_id,
        bool $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->teamName = $team_name;
        $this->description = $description;
        $this->leaderId = $leader_id;
        $this->isActive = $is_active;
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
        ?string $team_name,
        ?string $description,
        ?int $leader_id,
        ?bool $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) ($team_name ?? ''),
            $description,
            $leader_id,
            (bool) ($is_active ?? true),
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $team_name,
        ?string $description,
        ?int $leader_id,
        ?bool $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) ($team_name ?? ''),
            $description,
            $leader_id,
            (bool) ($is_active ?? true),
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
            team_name: (string) ($attributes['team_name'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            leader_id: self::parseNullableInt($attributes['leader_id'] ?? null),
            is_active: (bool) ($attributes['is_active'] ?? true),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getTeamName(): string
    {
        return $this->teamName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getLeaderId(): ?int
    {
        return $this->leaderId;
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
