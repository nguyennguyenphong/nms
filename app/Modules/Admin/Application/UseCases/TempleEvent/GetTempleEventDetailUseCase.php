<?php

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;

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
