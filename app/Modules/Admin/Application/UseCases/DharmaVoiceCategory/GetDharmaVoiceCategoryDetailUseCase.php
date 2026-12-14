<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;

class GetDharmaVoiceCategoryDetailUseCase extends BaseUseCase
{
    public function __construct(protected DharmaVoiceCategoryService $service) {}

    public function execute(int $id): DharmaVoiceCategoryEntity
    {
        return $this->service->findById($id);
    }
}
