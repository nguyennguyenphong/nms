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
        string $fundName,
        ?string $description,
        ?float $goalAmount,
        float $raisedAmount,
        ?Carbon $startDate,
        ?Carbon $endDate,
        bool $isActive,
        int $displayOrder,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->slug = $slug;
        $this->fundName = $fundName;
        $this->description = $description;
        $this->goalAmount = $goalAmount;
        $this->raisedAmount = $raisedAmount;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;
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
        ?string $slug,
        ?string $fundName,
        ?string $description,
        ?float $goalAmount,
        ?float $raisedAmount,
        ?Carbon $startDate,
        ?Carbon $endDate,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            $slug,
            (string) $fundName,
            $description,
            $goalAmount,
            (float) $raisedAmount,
            $startDate,
            $endDate,
            (bool) $isActive,
            (int) $displayOrder,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $slug,
        ?string $fundName,
        ?string $description,
        ?float $goalAmount,
        ?float $raisedAmount,
        ?Carbon $startDate,
        ?Carbon $endDate,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            $slug,
            (string) $fundName,
            $description,
            $goalAmount,
            (float) $raisedAmount,
            $startDate,
            $endDate,
            (bool) $isActive,
            (int) $displayOrder,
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
            slug: self::normalizeNullableString($attributes['slug'] ?? null),
            fundName: (string) ($attributes['fund_name'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            goalAmount: self::parseNullableFloat($attributes['goal_amount'] ?? null),
            raisedAmount: (float) ($attributes['raised_amount'] ?? 0),
            startDate: self::parseNullableCarbon($attributes['start_date'] ?? null),
            endDate: self::parseNullableCarbon($attributes['end_date'] ?? null),
            isActive: (bool) ($attributes['is_active'] ?? true),
            displayOrder: (int) ($attributes['display_order'] ?? 0),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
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
