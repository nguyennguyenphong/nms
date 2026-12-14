<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Retreat;

use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class GetTotalDeletedRetreatsUseCase extends BaseUseCase
{
    public function __construct(
        protected RetreatService $service
    ) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedRetreats();
    }
}
