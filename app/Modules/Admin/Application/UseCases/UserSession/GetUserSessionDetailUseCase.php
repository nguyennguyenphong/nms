<?php

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;

class GetUserSessionDetailUseCase
{
    protected UserSessionService $service;

    public function __construct(UserSessionService $service)
    {
        $this->service = $service;
    }

    public function execute(string $id): UserSessionEntity
    {
        return $this->service->findById($id);
    }
}
