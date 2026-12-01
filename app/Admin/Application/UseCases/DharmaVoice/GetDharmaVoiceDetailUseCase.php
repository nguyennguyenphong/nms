<?php

namespace App\Admin\Application\UseCases\DharmaVoice;

use App\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use App\Admin\Services\DharmaVoice\DharmaVoiceService;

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
