<?php

namespace App\Modules\Admin\Application\UseCases\Retreat;

use App\Modules\Admin\Application\Services\Retreat\RetreatService;

class GetTotalDeletedRetreatsUseCase
{
    protected RetreatService $service;

    public function __construct(RetreatService $service)
    {
        $this->service = $service;
    }

    public function execute(): int
    {
        return $this->service->getTotalDeletedRetreats();
    }
}
