<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleRule;

class TempleRuleViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $motto,
        public readonly ?string $description,
        public readonly ?string $preamble,
        public readonly ?string $general_regulations,
        public readonly ?string $retreatant_rules,
        public readonly ?string $schedule_content,
        public readonly ?string $prohibited_items,
        public readonly ?string $note,
        public readonly ?int $is_active,
        public readonly ?int $display_order,
        public readonly ?int $version,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            motto: $entity->getMotto(),
            description: $entity->getDescription(),
            preamble: $entity->getPreamble(),
            general_regulations: $entity->getGeneralRegulations(),
            retreatant_rules: $entity->getRetreatantRules(),
            schedule_content: $entity->getScheduleContent(),
            prohibited_items: $entity->getProhibitedItems(),
            note: $entity->getNote(),
            is_active: $entity->getIsActive(),
            display_order: $entity->getDisplayOrder(),
            version: $entity->getVersion(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
        );
    }
}
