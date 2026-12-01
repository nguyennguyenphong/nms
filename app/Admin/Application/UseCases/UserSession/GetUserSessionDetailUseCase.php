<?php

namespace App\Admin\Application\UseCases\UserSession;

use App\Admin\Domain\Entities\UserSession as UserSessionEntity;
use App\Admin\Services\UserSession\UserSessionService;

class GetUserSessionDetailUseCase
{
    protected UserSessionService $service;

    public function __construct(UserSessionService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): UserSessionEntity
    {
        return $this->service->findById($id);
    }
}
