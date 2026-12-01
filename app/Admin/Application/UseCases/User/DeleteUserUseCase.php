<?php

namespace App\Admin\Application\UseCases\User;

use App\Admin\Services\User\UserService;

class DeleteUserUseCase
{
    protected UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
