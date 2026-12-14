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
        string $teamName,
        ?string $description,
        ?int $leaderId,
        bool $isActive,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->teamName = $teamName;
        $this->description = $description;
        $this->leaderId = $leaderId;
        $this->isActive = $isActive;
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
        ?string $teamName,
        ?string $description,
        ?int $leaderId,
        ?bool $isActive,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) ($teamName ?? ''),
            $description,
            $leaderId,
            (bool) ($isActive ?? true),
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $teamName,
        ?string $description,
        ?int $leaderId,
        ?bool $isActive,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) ($teamName ?? ''),
            $description,
            $leaderId,
            (bool) ($isActive ?? true),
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
            teamName: (string) ($attributes['team_name'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            leaderId: self::parseNullableInt($attributes['leader_id'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
