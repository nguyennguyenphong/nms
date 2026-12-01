<?php

namespace App\Modules\Admin\Application\UseCases\ExportTemplate;

use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllExportTemplateUseCase
{
    protected ExportTemplateService $service;

    public function __construct(ExportTemplateService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getService(): ExportTemplateService
    {
        return $this->service;
    }
}
