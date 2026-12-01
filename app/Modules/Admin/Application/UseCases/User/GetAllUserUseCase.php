<?php

namespace App\Modules\Admin\Application\UseCases\User;

use App\Modules\Admin\Application\Services\User\UserService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllUserUseCase
{
    protected UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getAll(): array
    {
        return $this->service->getAll();
    }
}
