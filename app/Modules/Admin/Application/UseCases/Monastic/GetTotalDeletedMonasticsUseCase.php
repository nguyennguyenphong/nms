<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class GetTotalDeletedMonasticsUseCase extends BaseUseCase
{
    public function __construct(
        private readonly MonasticService $service
    ) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedData();
    }
}
