<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;

/**
 * Shared base class for category domain entities.
 */
abstract class BaseCategoryEntity extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;
    use HasVersion;

    protected const MAX_NAME_LENGTH = 255;

    protected const MAX_SLUG_LENGTH = 255;

    protected ?string $slug = null;

    protected ?string $description = null;

    protected int $displayOrder = 1;

    protected function initializeCategoryBase(
        int $id,
        ?string $slug,
        ?string $description,
        bool $isActive,
        int $displayOrder,
        int $version,
        AuditMetadata $audit,
    ): void {
        $this->id = $id;
        $this->slug = $slug;
        $this->description = $description;
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;
        $this->version = $version;
        $this->audit = $audit;
    }

    protected function validateCategoryBase(string $slugExceededMessage): void
    {
        self::assertMaxLength($this->slug, self::MAX_SLUG_LENGTH, $slugExceededMessage);
        $this->validateVersion();
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
    }
}
