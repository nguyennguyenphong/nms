<?php

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\Services\Monastic\MonasticService;

class GetTotalDeletedMonasticsUseCase
{
    public function __construct(private readonly MonasticService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedData();
    }
}
