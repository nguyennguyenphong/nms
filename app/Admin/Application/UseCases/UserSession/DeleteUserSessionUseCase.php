<?php

namespace App\Admin\Application\UseCases\UserSession;

use App\Admin\Services\UserSession\UserSessionService;

class DeleteUserSessionUseCase
{
    protected UserSessionService $service;

    public function __construct(UserSessionService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
