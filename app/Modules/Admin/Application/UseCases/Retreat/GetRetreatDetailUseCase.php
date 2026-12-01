<?php

namespace App\Modules\Admin\Application\UseCases\Retreat;

use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;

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
