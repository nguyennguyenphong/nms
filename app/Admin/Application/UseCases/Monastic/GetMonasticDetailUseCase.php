<?php

namespace App\Admin\Application\UseCases\Monastic;

use App\Admin\Domain\Entities\Monastic;
use App\Admin\Services\Monastic\MonasticService;

class GetMonasticDetailUseCase
{
    public function __construct(private readonly MonasticService $service) {}

    public function execute(string $code): Monastic
    {
        return $this->service->findByCode($code);
    }
}
