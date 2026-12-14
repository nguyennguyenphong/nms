<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing a volunteer team member.
 */
class VolunteerTeamMember extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private int $teamId;

    private int $buddhistId;

    private Carbon $joinedAt;

    private ?Carbon $leftAt;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        int $team_id,
        int $buddhist_id,
        Carbon $joined_at,
        ?Carbon $left_at,
        bool $is_active,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->teamId = $team_id;
        $this->buddhistId = $buddhist_id;
        $this->joinedAt = $joined_at;
        $this->leftAt = $left_at;
        $this->isActive = $is_active;
        $this->audit = new AuditMetadata(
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
        ?int $buddhist_id,
        ?Carbon $joined_at,
        ?Carbon $left_at,
        ?bool $is_active,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (int) ($team_id ?? 0),
            (int) ($buddhist_id ?? 0),
            $joined_at ?? Carbon::now(),
            $left_at,
            (bool) ($is_active ?? true),
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?int $team_id,
        ?int $buddhist_id,
        ?Carbon $joined_at,
        ?Carbon $left_at,
        ?bool $is_active,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (int) ($team_id ?? 0),
            (int) ($buddhist_id ?? 0),
            $joined_at ?? Carbon::now(),
            $left_at,
            (bool) ($is_active ?? true),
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
            buddhist_id: (int) ($attributes['buddhist_id'] ?? 0),
            joined_at: self::parseNullableCarbon($attributes['joined_at'] ?? null) ?? Carbon::now(),
            left_at: self::parseNullableCarbon($attributes['left_at'] ?? null),
            is_active: (bool) ($attributes['is_active'] ?? true),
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

    public function getBuddhistId(): int
    {
        return $this->buddhistId;
    }

    public function getJoinedAt(): Carbon
    {
        return $this->joinedAt;
    }

    public function getLeftAt(): ?Carbon
    {
        return $this->leftAt;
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
