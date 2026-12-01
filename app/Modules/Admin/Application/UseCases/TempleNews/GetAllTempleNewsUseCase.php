<?php

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleNewsUseCase
{
    protected TempleNewsService $service;

    public function __construct(TempleNewsService $service)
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
