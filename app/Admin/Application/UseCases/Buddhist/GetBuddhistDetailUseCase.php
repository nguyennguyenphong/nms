<?php

namespace App\Admin\Application\UseCases\Buddhist;

use App\Admin\Domain\Entities\Buddhist;
use App\Admin\Services\Buddhist\BuddhistService;

class GetBuddhistDetailUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    public function execute(string $code): Buddhist
    {
        return $this->service->findByCode($code);
    }
}
