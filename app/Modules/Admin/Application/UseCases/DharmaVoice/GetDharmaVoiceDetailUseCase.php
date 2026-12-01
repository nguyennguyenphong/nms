<?php

namespace App\Modules\Admin\Application\UseCases\DharmaVoice;

use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;

class GetDharmaVoiceDetailUseCase
{
    protected DharmaVoiceService $service;

    public function __construct(DharmaVoiceService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): DharmaVoiceEntity
    {
        return $this->service->findByCode($code);
    }
}
