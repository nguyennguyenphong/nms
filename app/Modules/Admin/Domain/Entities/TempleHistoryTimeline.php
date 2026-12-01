<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleHistoryTimeline
{
    private ?int $id;


    private ?int $history_year;

    private ?string $history_timeline_name;

    private ?string $description;

    private ?int $is_active;

    private ?int $display_order;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;


    private ?string $updated_name;


    public function __construct(
        ?int $id,
        ?int $history_year,
        ?string $history_timeline_name,
        ?string $description,
        ?int $is_active,
        ?int $display_order,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->history_year = $history_year;
        $this->history_timeline_name = $history_timeline_name;
        $this->description = $description;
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
        ?int $history_year,
        ?string $history_timeline_name,
        ?string $description,
        ?int $is_active,
        ?int $display_order,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $history_year,
            $history_timeline_name,
            $description,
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
        ?int $id,
        ?int $history_year,
        ?string $history_timeline_name,
        ?string $description,
        ?int $is_active,
        ?int $display_order,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $history_year,
            $history_timeline_name,
            $description,
            $is_active,
            $display_order,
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

    public function getHistoryYear(): ?int
    {
        return $this->history_year;
    }

    public function getHistoryTimelineName(): ?string
    {
        return $this->history_timeline_name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIsActive(): ?int
    {
        return $this->is_active;
    }

    public function getDisplayOrder(): ?int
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
