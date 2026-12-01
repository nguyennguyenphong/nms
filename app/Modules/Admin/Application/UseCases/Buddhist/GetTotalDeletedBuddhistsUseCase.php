<?php

namespace App\Modules\Admin\Application\UseCases\Buddhist;

use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;

class GetTotalDeletedBuddhistsUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedData();
    }
}
