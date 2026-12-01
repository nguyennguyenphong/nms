<?php

namespace App\Admin\Application\UseCases\Retreat;

use App\Admin\Services\Retreat\RetreatService;

class GetTotalOngoingRetreatsUseCase
{
    protected RetreatService $service;

    public function __construct(RetreatService $service)
    {
        $this->service = $service;
    }

    public function execute(): int
    {
        return $this->service->getTotalOngoingRetreats();
    }
}
