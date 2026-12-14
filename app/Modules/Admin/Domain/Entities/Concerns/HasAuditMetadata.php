<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities\Concerns;

use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;

/**
 * Provides audit metadata tracking and soft-delete state inspection for domain entities.
 */
trait HasAuditMetadata
{
    protected AuditMetadata $audit;

    public function getAudit(): AuditMetadata
    {
        return $this->audit;
    }

    public function isTrashed(): bool
    {
        return $this->audit->getDeletedAt() !== null;
    }

    /**
     * Refresh audit metadata when applying a domain update while preserving creation info.
     */
    protected function refreshAudit(?int $updatedBy = null): void
    {
        if ($updatedBy === null && $this->audit->getCreatedBy() === null) {
            return;
        }

        $this->audit = new AuditMetadata(
            deletedAt: $this->audit->getDeletedAt(),
            createdAt: $this->audit->getCreatedAt(),
            updatedAt: $this->audit->getUpdatedAt(),
            createdBy: $this->audit->getCreatedBy(),
            updatedBy: $updatedBy ?? $this->audit->getUpdatedBy(),
        );
    }
}
