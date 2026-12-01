<?php

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllCharityActivityUseCase
{
    protected CharityActivityService $service;

    public function __construct(CharityActivityService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    public function getService(): CharityActivityService
    {
        return $this->service;
    }
}
