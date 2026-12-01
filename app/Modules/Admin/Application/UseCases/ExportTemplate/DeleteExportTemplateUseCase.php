<?php

namespace App\Modules\Admin\Application\UseCases\ExportTemplate;

use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateService;

class DeleteExportTemplateUseCase
{
    protected ExportTemplateService $service;

    public function __construct(ExportTemplateService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
