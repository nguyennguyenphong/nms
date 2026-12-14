<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\UserSession;

use App\Modules\Admin\Application\Services\UserSession\UserSessionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteUserSessionUseCase extends BaseUseCase
{
    public function __construct(
        protected UserSessionService $service,
    ) {}

    public function execute(string $id): bool
    {
        return $this->service->delete($id);
    }
}
