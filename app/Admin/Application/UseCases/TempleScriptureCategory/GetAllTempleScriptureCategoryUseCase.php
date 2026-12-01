<?php

namespace App\Admin\Application\UseCases\TempleScriptureCategory;

use App\Admin\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleScriptureCategoryUseCase
{
    protected TempleScriptureCategoryService $service;

    public function __construct(TempleScriptureCategoryService $service)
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
