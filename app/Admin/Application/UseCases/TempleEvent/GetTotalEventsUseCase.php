<?php

namespace App\Admin\Application\UseCases\TempleEvent;

use App\Admin\Services\TempleEvent\TempleEventService;

class GetTotalEventsUseCase
{
    public function __construct(private readonly TempleEventService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalEvents();
    }
}
