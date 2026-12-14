<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\RetreatCategory;

use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

/**
 * Presentation ViewModel for Retreat Category.
 */
class RetreatCategoryViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $slug,
        public readonly string $retreatCategoryName,
        public readonly int $displayOrder,
        public readonly bool $isActive,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly int $version = 1,
        public readonly ?string $deletedAt = null,
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly ?string $createdName = null,
        public readonly ?string $updatedName = null,
        public readonly ?string $description = null,
    ) {}

    public static function fromEntity(RetreatCategoryEntity $entity): self
    {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            slug: method_exists($entity, 'getSlug') ? $entity->getSlug() : null,
            retreatCategoryName: $entity->getRetreatCategoryName(),
            displayOrder: $entity->getDisplayOrder(),
            isActive: $entity->getIsActive(),
            version: method_exists($entity, 'getVersion') ? $entity->getVersion() : 1,
            deletedAt: $audit->getDeletedAt()?->toDateTimeString(),
            createdAt: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $audit->getCreatedBy(),
            updatedBy: $audit->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            description: method_exists($entity, 'getDescription') ? $entity->getDescription() : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $createdFormatted = self::formatNullableDatetime($this->createdAt);
        $updatedFormatted = self::formatNullableDatetime($this->updatedAt);

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'retreat_category_name' => $this->retreatCategoryName,
            'description' => $this->description,
            'display_order' => $this->displayOrder,
            'is_active' => $this->isActive,
            'is_active_label' => $this->isActive ? trans('admin.stats.yes') : trans('admin.stats.no'),
            'is_active_badge' => $this->isActive ? 'success' : 'danger',
            'version' => $this->version,
            'created_name' => $this->createdName ?? '-',
            'updated_name' => $this->updatedName ?? '-',
            'creator_name' => $this->createdName,
            'updater_name' => $this->updatedName,
            'created_at' => $createdFormatted,
            'updated_at' => $updatedFormatted,
            'created_at_formatted' => $createdFormatted,
            'updated_at_formatted' => $updatedFormatted,
            'detail_url' => $this->id ? route('admin.retreat-category.detail', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.retreat-category.confirmDelete', $this->id) : null,
            'delete_url' => $this->id ? route('admin.retreat-category.delete', $this->id) : null,
        ];
    }
}
