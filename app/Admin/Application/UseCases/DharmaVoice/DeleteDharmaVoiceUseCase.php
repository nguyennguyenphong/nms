<?php

namespace App\Admin\Application\UseCases\DharmaVoice;

use App\Admin\Services\DharmaVoice\DharmaVoiceService;

class DeleteDharmaVoiceUseCase
{
    protected DharmaVoiceService $service;

    public function __construct(DharmaVoiceService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
