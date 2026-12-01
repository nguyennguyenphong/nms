<?php

namespace App\Admin\Application\UseCases\Retreat;

use App\Admin\Services\Retreat\RetreatService;

class DeleteRetreatUseCase
{
    protected RetreatService $service;

    public function __construct(RetreatService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
