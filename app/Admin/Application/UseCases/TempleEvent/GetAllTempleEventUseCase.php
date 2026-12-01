<?php

namespace App\Admin\Application\UseCases\TempleEvent;

use App\Admin\Services\TempleEvent\TempleEventService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleEventUseCase
{
    protected TempleEventService $service;

    public function __construct(TempleEventService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
