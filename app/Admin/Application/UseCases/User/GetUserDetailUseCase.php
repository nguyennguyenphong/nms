<?php

namespace App\Admin\Application\UseCases\User;

use App\Admin\Domain\Entities\User as UserEntity;
use App\Admin\Services\User\UserService;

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
