<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ExportTemplate;

use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;

class CreateExportTemplateUseCase extends BaseUseCase
{
    public function __construct(protected ExportTemplateService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): ExportTemplateEntity
    {
        // Decode variables JSON if uploaded as a raw string or keep as array
        $variables = $data['variables'] ?? [];
        if (is_string($variables)) {
            $variables = json_decode($variables, true) ?? [];
        }

        $authId = $this->resolveAuthId();

        $entity = ExportTemplateEntity::create(
            name: (string) ($data['name'] ?? ''),
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            type: (string) ($data['type'] ?? 'other'),
            description: isset($data['description']) ? (string) $data['description'] : null,
            htmlContent: (string) ($data['html_content'] ?? ''),
            cssContent: isset($data['css_content']) ? (string) $data['css_content'] : null,
            variables: (array) $variables,
            orientation: (string) ($data['orientation'] ?? 'portrait'),
            paperSize: (string) ($data['paper_size'] ?? 'A4'),
            isActive: (bool) ($data['is_active'] ?? true),
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
