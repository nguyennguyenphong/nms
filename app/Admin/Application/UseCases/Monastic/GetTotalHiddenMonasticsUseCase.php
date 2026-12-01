<?php

namespace App\Admin\Application\UseCases\Monastic;

use App\Admin\Services\Monastic\MonasticService;

class GetTotalHiddenMonasticsUseCase
{
    public function __construct(private readonly MonasticService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalHiddenData();
    }
}
