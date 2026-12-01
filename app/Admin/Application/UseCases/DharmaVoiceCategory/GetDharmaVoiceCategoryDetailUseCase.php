<?php

namespace App\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use App\Admin\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;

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
