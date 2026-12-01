<?php

namespace App\Admin\Application\UseCases\Buddhist;

use App\Admin\Services\Buddhist\BuddhistService;

class DeleteBuddhistUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
