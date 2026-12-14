<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ExportTemplate;

use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;

class GetExportTemplateDetailUseCase extends BaseUseCase
{
    public function __construct(protected ExportTemplateService $service) {}

    public function execute(int $id): ExportTemplateEntity
    {
        return $this->service->findById($id);
    }
}
