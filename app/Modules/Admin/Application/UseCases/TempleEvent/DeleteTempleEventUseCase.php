<?php

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;

class DeleteTempleEventUseCase
{
    protected TempleEventService $service;

    public function __construct(TempleEventService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
