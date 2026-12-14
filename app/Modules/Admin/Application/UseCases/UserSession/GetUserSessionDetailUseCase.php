<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\UserSession as UserSessionEntity;

class GetUserSessionDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected UserSessionService $service,
    ) {}

    public function execute(string $id): UserSessionEntity
    {
        return $this->service->findById($id);
    }
}
