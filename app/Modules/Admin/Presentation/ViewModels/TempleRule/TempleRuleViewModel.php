<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleRule;

use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleRuleViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $motto,
        public readonly ?string $description,
        public readonly string $preamble,
        public readonly string $generalRegulations,
        public readonly ?string $retreatantRules,
        public readonly string $scheduleContent,
        public readonly ?string $prohibitedItems,
        public readonly ?string $note,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly int $version,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(TempleRuleEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            motto: $entity->getMotto(),
            description: $entity->getDescription(),
            preamble: $entity->getPreamble(),
            generalRegulations: $entity->getGeneralRegulations(),
            retreatantRules: $entity->getRetreatantRules(),
            scheduleContent: $entity->getScheduleContent(),
            prohibitedItems: $entity->getProhibitedItems(),
            note: $entity->getNote(),
            isActive: $entity->getIsActive(),
            displayOrder: $entity->getDisplayOrder(),
            version: $entity->getVersion(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()->toDateTimeString(),
            updatedAt: $entity->getUpdatedAt()->toDateTimeString(),
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'motto' => $this->motto,
            'description' => $this->description,
            'preamble' => $this->preamble,
            'general_regulations' => $this->generalRegulations,
            'retreatant_rules' => $this->retreatantRules,
            'schedule_content' => $this->scheduleContent,
            'prohibited_items' => $this->prohibitedItems,
            'note' => $this->note,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
            'version' => $this->version,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
