<?php

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Domain\Entities\Monastic;

class GetMonasticDetailUseCase
{
    public function __construct(private readonly MonasticService $service) {}

    public function execute(string $code): Monastic
    {
        return $this->service->findByCode($code);
    }
}
