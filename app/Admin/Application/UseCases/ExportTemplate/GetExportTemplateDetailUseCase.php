<?php

namespace App\Admin\Application\UseCases\ExportTemplate;

use App\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;
use App\Admin\Services\ExportTemplate\ExportTemplateService;

class GetExportTemplateDetailUseCase
{
    protected ExportTemplateService $service;

    public function __construct(ExportTemplateService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): ExportTemplateEntity
    {
        return $this->service->findByCode($code);
    }
}
