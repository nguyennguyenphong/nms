<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class ContentRevision extends BaseEntity
{
    use HasAuditMetadata;

    private string $revisionableType;

    private int $revisionableId;

    private int $versionNumber;

    private array $snapshot;

    private ?string $changeSummary;

    private ?string $createdName;

    public function __construct(
        int $id,
        string $revisionable_type,
        int $revisionable_id,
        int $version_number,
        array $snapshot,
        ?string $change_summary,
        ?Carbon $created_at,
        ?int $created_by,
        ?string $created_name = null,
    ) {
        $this->id = $id;
        $this->revisionableType = $revisionable_type;
        $this->revisionableId = $revisionable_id;
        $this->versionNumber = $version_number;
        $this->snapshot = $snapshot;
        $this->changeSummary = $change_summary;
        $this->audit = new AuditMetadata(
            createdAt: $created_at,
            createdBy: $created_by,
        );
        $this->createdName = $created_name;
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
            (string) $revisionable_type,
            (int) $revisionable_id,
            (int) $version_number,
            $snapshot ?? [],
            $change_summary,
            null,
            $created_by
        );
    }

    public static function update(
        int $id,
        ?string $revisionable_type,
        ?int $revisionable_id,
        ?int $version_number,
        ?array $snapshot,
        ?string $change_summary
    ): self {
        return new self(
            $id,
            (string) $revisionable_type,
            (int) $revisionable_id,
            (int) $version_number,
            $snapshot ?? [],
            $change_summary,
            null,
            null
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
            revisionable_type: (string) ($attributes['revisionable_type'] ?? ''),
            revisionable_id: (int) ($attributes['revisionable_id'] ?? 0),
            version_number: (int) ($attributes['version_number'] ?? 1),
            snapshot: isset($attributes['snapshot']) && is_array($attributes['snapshot']) ? $attributes['snapshot'] : [],
            change_summary: self::normalizeNullableString($attributes['change_summary'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
        );
    }

    public function getRevisionableType(): string
    {
        return $this->revisionableType;
    }

    public function getRevisionableId(): int
    {
        return $this->revisionableId;
    }

    public function getVersionNumber(): int
    {
        return $this->versionNumber;
    }

    public function getSnapshot(): array
    {
        return $this->snapshot;
    }

    public function getChangeSummary(): ?string
    {
        return $this->changeSummary;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }
}
