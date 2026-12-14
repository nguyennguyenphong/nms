<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ExportTemplate;

use App\Modules\Admin\Application\DTOs\ExportTemplate\ExportTemplateDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateExportTemplateUseCase extends BaseUseCase
{
    public function __construct(private readonly ExportTemplateService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = ExportTemplateDTO::forUpdate(
            data: $data,
            id: $id,
            userId: $this->resolveAuthId()
        );

        return $this->service->update($dto);
    }
}
