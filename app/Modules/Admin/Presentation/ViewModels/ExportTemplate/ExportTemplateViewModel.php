<?php

namespace App\Modules\Admin\Presentation\ViewModels\ExportTemplate;

class ExportTemplateViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $code,
        public readonly string $name,
        public readonly string $slug,
        public readonly string $type,
        public readonly ?string $description,
        public readonly string $html_content,
        public readonly ?string $css_content,
        public readonly array $variables,
        public readonly string $orientation,
        public readonly string $paper_size,
        public readonly int $is_active,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
        public readonly ?int $model_id = null,
        public readonly ?string $model_name = null,
        public readonly ?string $model_display_name = null
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            name: $entity->getName(),
            slug: $entity->getSlug(),
            type: $entity->getType(),
            description: $entity->getDescription(),
            html_content: $entity->getHtmlContent(),
            css_content: $entity->getCssContent(),
            variables: $entity->getVariables(),
            orientation: $entity->getOrientation(),
            paper_size: $entity->getPaperSize(),
            is_active: $entity->getIsActive(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            model_id: method_exists($entity, 'getModelId') ? $entity->getModelId() : null,
            model_name: method_exists($entity, 'getModelName') ? $entity->getModelName() : null,
            model_display_name: method_exists($entity, 'getModelDisplayName') ? $entity->getModelDisplayName() : null
        );
    }
}
