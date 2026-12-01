<?php

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\Services\Monastic\MonasticService;

class DeleteMonasticUseCase
{
    public function __construct(private readonly MonasticService $service) {}

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
