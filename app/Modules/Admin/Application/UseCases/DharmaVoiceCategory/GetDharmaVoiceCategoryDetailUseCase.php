<?php

namespace App\Modules\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;

class GetDharmaVoiceCategoryDetailUseCase
{
    protected DharmaVoiceCategoryService $service;

    public function __construct(DharmaVoiceCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): DharmaVoiceCategoryEntity
    {
        return $this->service->findByCode($code);
    }
}
