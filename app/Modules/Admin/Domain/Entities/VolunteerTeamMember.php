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
        int $teamId,
        int $buddhistId,
        Carbon $joinedAt,
        ?Carbon $leftAt,
        bool $isActive,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->teamId = $teamId;
        $this->buddhistId = $buddhistId;
        $this->joinedAt = $joinedAt;
        $this->leftAt = $leftAt;
        $this->isActive = $isActive;
        $this->audit = new AuditMetadata(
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
        ?int $buddhistId,
        ?Carbon $joinedAt,
        ?Carbon $leftAt,
        ?bool $isActive,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (int) ($teamId ?? 0),
            (int) ($buddhistId ?? 0),
            $joinedAt ?? Carbon::now(),
            $leftAt,
            (bool) ($isActive ?? true),
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?int $teamId,
        ?int $buddhistId,
        ?Carbon $joinedAt,
        ?Carbon $leftAt,
        ?bool $isActive,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (int) ($teamId ?? 0),
            (int) ($buddhistId ?? 0),
            $joinedAt ?? Carbon::now(),
            $leftAt,
            (bool) ($isActive ?? true),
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
            buddhistId: (int) ($attributes['buddhist_id'] ?? 0),
            joinedAt: self::parseNullableCarbon($attributes['joined_at'] ?? null) ?? Carbon::now(),
            leftAt: self::parseNullableCarbon($attributes['left_at'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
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
