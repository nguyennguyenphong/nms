<?php

namespace App\Admin\Application\UseCases\RetreatCategory;

use App\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use App\Admin\Services\RetreatCategory\RetreatCategoryService;

class GetRetreatCategoryDetailUseCase
{
    protected RetreatCategoryService $service;

    public function __construct(RetreatCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): RetreatCategoryEntity
    {
        return $this->service->findByCode($code);
    }
}
