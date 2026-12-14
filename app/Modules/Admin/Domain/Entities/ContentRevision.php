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
        string $revisionableType,
        int $revisionableId,
        int $versionNumber,
        array $snapshot,
        ?string $changeSummary,
        ?Carbon $createdAt,
        ?int $createdBy,
        ?string $createdName = null,
    ) {
        $this->id = $id;
        $this->revisionableType = $revisionableType;
        $this->revisionableId = $revisionableId;
        $this->versionNumber = $versionNumber;
        $this->snapshot = $snapshot;
        $this->changeSummary = $changeSummary;
        $this->audit = new AuditMetadata(
            createdAt: $createdAt,
            createdBy: $createdBy,
        );
        $this->createdName = $createdName;
    }

    public static function create(
        ?string $revisionableType,
        ?int $revisionableId,
        ?int $versionNumber,
        ?array $snapshot,
        ?string $changeSummary,
        ?int $createdBy
    ): self {
        return new self(
            0,
            (string) $revisionableType,
            (int) $revisionableId,
            (int) $versionNumber,
            $snapshot ?? [],
            $changeSummary,
            null,
            $createdBy
        );
    }

    public static function update(
        int $id,
        ?string $revisionableType,
        ?int $revisionableId,
        ?int $versionNumber,
        ?array $snapshot,
        ?string $changeSummary
    ): self {
        return new self(
            $id,
            (string) $revisionableType,
            (int) $revisionableId,
            (int) $versionNumber,
            $snapshot ?? [],
            $changeSummary,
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
            revisionableType: (string) ($attributes['revisionable_type'] ?? ''),
            revisionableId: (int) ($attributes['revisionable_id'] ?? 0),
            versionNumber: (int) ($attributes['version_number'] ?? 1),
            snapshot: isset($attributes['snapshot']) && is_array($attributes['snapshot']) ? $attributes['snapshot'] : [],
            changeSummary: self::normalizeNullableString($attributes['change_summary'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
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
