<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\User;

use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\User as UserEntity;

class GetUserDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected UserService $service,
    ) {}

    public function execute(int $id): UserEntity
    {
        return $this->service->findById($id);
    }
}
