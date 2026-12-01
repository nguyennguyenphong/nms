<?php

namespace App\Admin\Application\UseCases\ExportTemplate;

use App\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;
use App\Admin\Services\ExportTemplate\ExportTemplateService;
use Illuminate\Support\Facades\Auth;

class CreateExportTemplateUseCase
{
    protected ExportTemplateService $service;

    public function __construct(ExportTemplateService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): ExportTemplateEntity
    {
        // Decode variables JSON if uploaded as a raw string or keep as array
        $variables = $data['variables'] ?? [];
        if (is_string($variables)) {
            $variables = json_decode($variables, true) ?? [];
        }

        $entity = ExportTemplateEntity::create(
            code: null,
            name: $data['name'] ?? '',
            slug: $data['slug'] ?? null,
            type: $data['type'] ?? 'other',
            description: $data['description'] ?? null,
            html_content: $data['html_content'] ?? '',
            css_content: $data['css_content'] ?? null,
            variables: $variables,
            orientation: $data['orientation'] ?? 'portrait',
            paper_size: $data['paper_size'] ?? 'A4',
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
