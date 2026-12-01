<?php

namespace App\Modules\Admin\Application\UseCases\ExportTemplate;

use App\Modules\Admin\Application\DTOs\ExportTemplate\ExportTemplateDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateService;
use Illuminate\Support\Facades\Auth;

class UpdateExportTemplateUseCase
{
    public function __construct(private readonly ExportTemplateService $service) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = ExportTemplateDTO::forUpdate(
            data: $data,
            code: $code,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($dto);
    }
}
