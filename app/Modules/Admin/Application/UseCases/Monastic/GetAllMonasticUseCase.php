<?php

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\Services\Monastic\MonasticService;

class GetAllMonasticUseCase
{
    public function __construct(private readonly MonasticService $service) {}

    public function execute(?array $filters = null)
    {
        if ($filters === null) {
            return $this->service->getAll();
        }

        return $this->service->getPaginated($filters);
    }
}
