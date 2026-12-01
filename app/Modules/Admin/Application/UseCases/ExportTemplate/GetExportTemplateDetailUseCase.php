<?php

namespace App\Modules\Admin\Application\UseCases\ExportTemplate;

use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateService;
use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;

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
