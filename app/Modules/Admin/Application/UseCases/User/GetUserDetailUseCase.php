<?php

namespace App\Modules\Admin\Application\UseCases\User;

use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Domain\Entities\User as UserEntity;

class GetUserDetailUseCase
{
    protected UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): UserEntity
    {
        return $this->service->findByCode($code);
    }
}
