<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleRule
{
    private ?int $id;

    private ?string $code;

    private ?string $motto;

    private ?string $description;

    private ?string $preamble;

    private ?string $general_regulations;

    private ?string $retreatant_rules;

    private ?string $schedule_content;

    private ?string $prohibited_items;

    private ?string $note;

    private ?int $is_active;

    private ?int $display_order;

    private ?int $version;

    private ?Carbon $deleted_at;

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
        ?string $code,
        ?string $motto,
        ?string $description,
        ?string $preamble,
        ?string $general_regulations,
        ?string $retreatant_rules,
        ?string $schedule_content,
        ?string $prohibited_items,
        ?string $note,
        ?int $is_active,
        ?int $display_order,
        ?int $version,
        ?Carbon $deleted_at,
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
        $this->code = $code;
        $this->motto = $motto;
        $this->description = $description;
        $this->preamble = $preamble;
        $this->general_regulations = $general_regulations;
        $this->retreatant_rules = $retreatant_rules;
        $this->schedule_content = $schedule_content;
        $this->prohibited_items = $prohibited_items;
        $this->note = $note;
        $this->is_active = $is_active;
        $this->display_order = $display_order;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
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
        ?string $code,
        ?string $motto,
        ?string $description,
        ?string $preamble,
        ?string $general_regulations,
        ?string $retreatant_rules,
        ?string $schedule_content,
        ?string $prohibited_items,
        ?string $note,
        ?int $is_active,
        ?int $display_order,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            null,
            $motto,
            $description,
            $preamble,
            $general_regulations,
            $retreatant_rules,
            $schedule_content,
            $prohibited_items,
            $note,
            $is_active,
            $display_order,
            1,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
        ?string $motto,
        ?string $description,
        ?string $preamble,
        ?string $general_regulations,
        ?string $retreatant_rules,
        ?string $schedule_content,
        ?string $prohibited_items,
        ?string $note,
        ?int $is_active,
        ?int $display_order,
        ?int $version,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $motto,
            $description,
            $preamble,
            $general_regulations,
            $retreatant_rules,
            $schedule_content,
            $prohibited_items,
            $note,
            $is_active,
            $display_order,
            $version,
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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getMotto(): ?string
    {
        return $this->motto;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPreamble(): ?string
    {
        return $this->preamble;
    }

    public function getGeneralRegulations(): ?string
    {
        return $this->general_regulations;
    }

    public function getRetreatantRules(): ?string
    {
        return $this->retreatant_rules;
    }

    public function getScheduleContent(): ?string
    {
        return $this->schedule_content;
    }

    public function getProhibitedItems(): ?string
    {
        return $this->prohibited_items;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function getIsActive(): ?int
    {
        return $this->is_active;
    }

    public function getDisplayOrder(): ?int
    {
        return $this->display_order;
    }

    public function getVersion(): ?int
    {
        return $this->version;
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
