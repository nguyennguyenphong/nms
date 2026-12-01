<?php

namespace App\Admin\Application\UseCases\SecurityLog;

use App\Admin\Services\SecurityLog\SecurityLogService;

class DeleteSecurityLogUseCase
{
    protected SecurityLogService $service;

    public function __construct(SecurityLogService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
