<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEvent;

use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class GetTotalDeletedEventsUseCase extends BaseUseCase
{
    public function __construct(private readonly TempleEventService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedEvents();
    }
}
