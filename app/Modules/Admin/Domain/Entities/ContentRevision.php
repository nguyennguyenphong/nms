<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class ContentRevision
{
    private ?int $id;

    private ?string $revisionable_type;

    private ?int $revisionable_id;

    private ?int $version_number;

    private ?array $snapshot;

    private ?string $change_summary;

    private ?Carbon $created_at;

    private ?int $created_by;

    private ?string $created_name;

    private ?string $created_code;

    public function __construct(
        ?int $id,
        ?string $revisionable_type,
        ?int $revisionable_id,
        ?int $version_number,
        ?array $snapshot,
        ?string $change_summary,
        ?Carbon $created_at,
        ?int $created_by,
        ?string $created_name = null,
        ?string $created_code = null
    ) {
        $this->id = $id;
        $this->revisionable_type = $revisionable_type;
        $this->revisionable_id = $revisionable_id;
        $this->version_number = $version_number;
        $this->snapshot = $snapshot;
        $this->change_summary = $change_summary;
        $this->created_at = $created_at;
        $this->created_by = $created_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
    }

    public static function create(
        ?string $revisionable_type,
        ?int $revisionable_id,
        ?int $version_number,
        ?array $snapshot,
        ?string $change_summary,
        ?int $created_by
    ): self {
        return new self(
            0,
            $revisionable_type,
            $revisionable_id,
            $version_number,
            $snapshot,
            $change_summary,
            null,
            $created_by
        );
    }

    public static function update(
        ?int $id,
        ?string $revisionable_type,
        ?int $revisionable_id,
        ?int $version_number,
        ?array $snapshot,
        ?string $change_summary
    ): self {
        return new self(
            $id,
            $revisionable_type,
            $revisionable_id,
            $version_number,
            $snapshot,
            $change_summary,
            null,
            null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRevisionableType(): ?string
    {
        return $this->revisionable_type;
    }

    public function getRevisionableId(): ?int
    {
        return $this->revisionable_id;
    }

    public function getVersionNumber(): ?int
    {
        return $this->version_number;
    }

    public function getSnapshot(): ?array
    {
        return $this->snapshot;
    }

    public function getChangeSummary(): ?string
    {
        return $this->change_summary;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }
}
