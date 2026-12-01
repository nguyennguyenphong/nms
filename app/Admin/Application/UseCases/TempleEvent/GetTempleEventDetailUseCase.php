<?php

namespace App\Admin\Application\UseCases\TempleEvent;

use App\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Admin\Services\TempleEvent\TempleEventService;

class GetTempleEventDetailUseCase
{
    protected TempleEventService $service;

    public function __construct(TempleEventService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleEventEntity
    {
        return $this->service->findByCode($code);
    }
}
