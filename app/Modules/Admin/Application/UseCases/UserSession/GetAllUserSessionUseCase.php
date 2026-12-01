<?php

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Domain\Entities\UserSession;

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
