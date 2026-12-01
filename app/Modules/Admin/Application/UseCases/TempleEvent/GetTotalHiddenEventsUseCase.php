<?php

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;

class GetTotalHiddenEventsUseCase
{
    public function __construct(private readonly TempleEventService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalHiddenEvents();
    }
}
