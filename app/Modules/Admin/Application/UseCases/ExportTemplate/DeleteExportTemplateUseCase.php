<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ExportTemplate;

use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteExportTemplateUseCase extends BaseUseCase
{
    public function __construct(protected ExportTemplateService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
