<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\User;

use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteUserUseCase extends BaseUseCase
{
    public function __construct(
        protected UserService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
