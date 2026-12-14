<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteDharmaVoiceCategoryUseCase extends BaseUseCase
{
    public function __construct(protected DharmaVoiceCategoryService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
