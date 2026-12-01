<?php

namespace App\Admin\Application\UseCases\Retreat;

use App\Admin\Domain\Entities\Retreat as RetreatEntity;
use App\Admin\Services\Retreat\RetreatService;

class GetRetreatDetailUseCase
{
    protected RetreatService $service;

    public function __construct(RetreatService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): RetreatEntity
    {
        return $this->service->findByCode($code);
    }
}
