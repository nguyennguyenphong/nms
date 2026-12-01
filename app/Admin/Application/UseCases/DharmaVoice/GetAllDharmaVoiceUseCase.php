<?php

namespace App\Admin\Application\UseCases\DharmaVoice;

use App\Admin\Services\DharmaVoice\DharmaVoiceService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllDharmaVoiceUseCase
{
    protected DharmaVoiceService $service;

    public function __construct(DharmaVoiceService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getService(): DharmaVoiceService
    {
        return $this->service;
    }
}
