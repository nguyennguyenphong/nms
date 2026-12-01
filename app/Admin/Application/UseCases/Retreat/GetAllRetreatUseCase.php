<?php

namespace App\Admin\Application\UseCases\Retreat;

use App\Admin\Services\Retreat\RetreatService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllRetreatUseCase
{
    protected RetreatService $service;

    public function __construct(RetreatService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
