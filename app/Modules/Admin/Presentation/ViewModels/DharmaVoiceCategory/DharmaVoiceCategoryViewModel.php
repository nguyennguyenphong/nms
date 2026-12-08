<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\DharmaVoiceCategory;

use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use JsonSerializable;

class DharmaVoiceCategoryViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $slug,
        public readonly string $dharmaCategoryName,
        public readonly ?string $description,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly int $version,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $createdBy = null,
        public readonly ?string $updatedBy = null,
    ) {}

    public static function fromEntity(
        DharmaVoiceCategoryEntity $entity,
        ?string $createdBy = null,
        ?string $updatedBy = null,
    ): self {
        $audit = $entity->getAudit();

        return new self(
            id: $entity->getId(),
            slug: $entity->getSlug(),
            dharmaCategoryName: $entity->getDharmaCategoryName(),
            description: $entity->getDescription(),
            isActive: $entity->getIsActive(),
            displayOrder: $entity->getDisplayOrder(),
            version: $entity->getVersion(),
            createdAt: $audit->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $audit->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $createdFormatted = $this->createdAt !== '' ? formatDatetime($this->createdAt) : null;
        $updatedFormatted = $this->updatedAt !== '' ? formatDatetime($this->updatedAt) : null;

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'dharma_category_name' => $this->dharmaCategoryName,
            'description' => $this->description,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
            'version' => $this->version,
            'created_at' => $createdFormatted,
            'updated_at' => $updatedFormatted,
            'created_at_formatted' => $createdFormatted,
            'updated_at_formatted' => $updatedFormatted,
            'creator_name' => $this->createdBy,
            'updater_name' => $this->updatedBy,
            'detail_url' => $this->id ? route('admin.dharma-voice-category.detail', $this->id) : null,
            'delete_url' => $this->id ? route('admin.dharma-voice-category.delete', $this->id) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
