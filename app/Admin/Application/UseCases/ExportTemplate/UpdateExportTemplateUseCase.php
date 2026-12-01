<?php

namespace App\Admin\Application\UseCases\ExportTemplate;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\ExportTemplate\ExportTemplateDTO;
use App\Admin\Services\ExportTemplate\ExportTemplateService;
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
