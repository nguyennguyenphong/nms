<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\UserSession;

class GetAllUserSessionUseCase extends BaseUseCase
{
    public function __construct(
        protected UserSessionService $service,
    ) {}

    /**
     * @return array<int, UserSession>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
