<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class DonationFund
{
    private int $id;

    private ?string $slug;

    private string $fund_name;

    private ?string $description;

    private ?float $goal_amount;

    private float $raised_amount;

    private ?Carbon $start_date;

    private ?Carbon $end_date;

    private bool $is_active;

    private int $display_order;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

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
        $this->fund_name = $fund_name;
        $this->description = $description;
        $this->goal_amount = $goal_amount;
        $this->raised_amount = $raised_amount;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->is_active = $is_active;
        $this->display_order = $display_order;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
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
            $fund_name,
            $description,
            $goal_amount,
            $raised_amount,
            $start_date,
            $end_date,
            $is_active,
            $display_order,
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
            $fund_name,
            $description,
            $goal_amount,
            $raised_amount,
            $start_date,
            $end_date,
            $is_active,
            $display_order,
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getFundName(): string
    {
        return $this->fund_name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getGoalAmount(): ?float
    {
        return $this->goal_amount;
    }

    public function getRaisedAmount(): float
    {
        return $this->raised_amount;
    }

    public function getStartDate(): ?Carbon
    {
        return $this->start_date;
    }

    public function getEndDate(): ?Carbon
    {
        return $this->end_date;
    }

    public function getIsActive(): bool
    {
        return $this->is_active;
    }

    public function getDisplayOrder(): int
    {
        return $this->display_order;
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
