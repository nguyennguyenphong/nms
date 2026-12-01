<?php

namespace App\Admin\Application\UseCases\UserSession;

use App\Admin\Domain\Entities\UserSession;
use App\Admin\Services\UserSession\UserSessionService;

class GetAllUserSessionUseCase
{
    protected UserSessionService $service;

    public function __construct(UserSessionService $service)
    {
        $this->service = $service;
    }

    /** @return UserSession[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
