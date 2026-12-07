<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\ValueObjects;

use Carbon\Carbon;

final readonly class AuditMetadata
{
    public function __construct(
        private ?Carbon $deletedAt = null,
        private ?Carbon $createdAt = null,
        private ?Carbon $updatedAt = null,
        private ?int $createdBy = null,
        private ?int $updatedBy = null,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes): self
    {
        $createdBy = isset($attributes['created_by']) ? (int) $attributes['created_by'] : null;
        $updatedBy = array_key_exists('updated_by', $attributes) && $attributes['updated_by'] !== null
            ? (int) $attributes['updated_by']
            : $createdBy;

        return new self(
            deletedAt: ($attributes['deleted_at'] ?? null) instanceof Carbon ? $attributes['deleted_at'] : null,
            createdAt: ($attributes['created_at'] ?? null) instanceof Carbon ? $attributes['created_at'] : null,
            updatedAt: ($attributes['updated_at'] ?? null) instanceof Carbon ? $attributes['updated_at'] : null,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deletedAt;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updatedAt;
    }

    public function getCreatedBy(): ?int
    {
        return $this->createdBy;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updatedBy;
    }
}
