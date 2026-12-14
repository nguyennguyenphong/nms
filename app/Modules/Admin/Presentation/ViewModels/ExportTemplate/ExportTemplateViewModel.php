<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\ExportTemplate;

use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class ExportTemplateViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $slug,
        public readonly string $type,
        public readonly ?string $description,
        public readonly string $htmlContent,
        public readonly ?string $cssContent,
        public readonly array $variables,
        public readonly string $orientation,
        public readonly string $paperSize,
        public readonly bool $isActive,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly ?int $modelId = null,
        public readonly ?string $modelName = null,
        public readonly ?string $modelDisplayName = null,
    ) {}

    public static function fromEntity(ExportTemplateEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            name: $entity->getName(),
            slug: $entity->getSlug(),
            type: $entity->getType(),
            description: $entity->getDescription(),
            htmlContent: $entity->getHtmlContent(),
            cssContent: $entity->getCssContent(),
            variables: $entity->getVariables(),
            orientation: $entity->getOrientation(),
            paperSize: $entity->getPaperSize(),
            isActive: $entity->getIsActive(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            modelId: method_exists($entity, 'getModelId') ? $entity->getModelId() : null,
            modelName: method_exists($entity, 'getModelName') ? $entity->getModelName() : null,
            modelDisplayName: method_exists($entity, 'getModelDisplayName') ? $entity->getModelDisplayName() : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'description' => $this->description,
            'html_content' => $this->htmlContent,
            'css_content' => $this->cssContent,
            'variables' => $this->variables,
            'orientation' => $this->orientation,
            'paper_size' => $this->paperSize,
            'is_active' => $this->isActive,
            'deleted_at' => $this->deletedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'model_id' => $this->modelId,
            'model_name' => $this->modelName,
            'model_display_name' => $this->modelDisplayName,
        ];
    }
}
