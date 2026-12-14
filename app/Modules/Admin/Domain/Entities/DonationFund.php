<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class DonationFund extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private ?string $slug;

    private string $fundName;

    private ?string $description;

    private ?float $goalAmount;

    private float $raisedAmount;

    private ?Carbon $startDate;

    private ?Carbon $endDate;

    private int $displayOrder;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        ?string $slug,
        string $fund_name,
        ?string $description,
        ?float $goal_amount,
        float $raised_amount,
        ?Carbon $start_date,
        ?Carbon $end_date,
        bool $is_active,
        int $display_order,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->slug = $slug;
        $this->fundName = $fund_name;
        $this->description = $description;
        $this->goalAmount = $goal_amount;
        $this->raisedAmount = $raised_amount;
        $this->startDate = $start_date;
        $this->endDate = $end_date;
        $this->isActive = $is_active;
        $this->displayOrder = $display_order;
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
        ?string $slug,
        ?string $fund_name,
        ?string $description,
        ?float $goal_amount,
        ?float $raised_amount,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?bool $is_active,
        ?int $display_order,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $slug,
            (string) $fund_name,
            $description,
            $goal_amount,
            (float) $raised_amount,
            $start_date,
            $end_date,
            (bool) $is_active,
            (int) $display_order,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $slug,
        ?string $fund_name,
        ?string $description,
        ?float $goal_amount,
        ?float $raised_amount,
        ?Carbon $start_date,
        ?Carbon $end_date,
        ?bool $is_active,
        ?int $display_order,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $slug,
            (string) $fund_name,
            $description,
            $goal_amount,
            (float) $raised_amount,
            $start_date,
            $end_date,
            (bool) $is_active,
            (int) $display_order,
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
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
            fund_name: (string) ($attributes['fund_name'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            goal_amount: self::parseNullableFloat($attributes['goal_amount'] ?? null),
            raised_amount: (float) ($attributes['raised_amount'] ?? 0),
            start_date: self::parseNullableCarbon($attributes['start_date'] ?? null),
            end_date: self::parseNullableCarbon($attributes['end_date'] ?? null),
            is_active: (bool) ($attributes['is_active'] ?? true),
            display_order: (int) ($attributes['display_order'] ?? 0),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
            updated_name: self::normalizeNullableString($attributes['updated_name'] ?? null),
        );
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getFundName(): string
    {
        return $this->fundName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getGoalAmount(): ?float
    {
        return $this->goalAmount;
    }

    public function getRaisedAmount(): float
    {
        return $this->raisedAmount;
    }

    public function getStartDate(): ?Carbon
    {
        return $this->startDate;
    }

    public function getEndDate(): ?Carbon
    {
        return $this->endDate;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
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
