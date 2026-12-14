<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Monastic;

use App\Modules\Admin\Application\Services\Monastic\MonasticService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Monastic;

class GetMonasticDetailUseCase extends BaseUseCase
{
    public function __construct(
        private readonly MonasticService $service
    ) {}

    public function execute(int $id): Monastic
    {
        return $this->service->findById($id);
    }
}
