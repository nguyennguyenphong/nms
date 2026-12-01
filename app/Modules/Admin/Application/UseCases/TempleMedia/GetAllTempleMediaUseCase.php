<?php

namespace App\Modules\Admin\Application\UseCases\TempleMedia;

use App\Modules\Admin\Application\Services\TempleMedia\TempleMediaService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleMediaUseCase
{
    protected TempleMediaService $service;

    public function __construct(TempleMediaService $service)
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
