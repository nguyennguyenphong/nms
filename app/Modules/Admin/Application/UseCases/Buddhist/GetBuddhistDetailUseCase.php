<?php

namespace App\Modules\Admin\Application\UseCases\Buddhist;

use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
use App\Modules\Admin\Domain\Entities\Buddhist;

class GetBuddhistDetailUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    public function execute(string $code): Buddhist
    {
        return $this->service->findByCode($code);
    }
}
