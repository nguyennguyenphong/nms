<?php

namespace App\Admin\Application\UseCases\RetreatCategory;

use App\Admin\Services\RetreatCategory\RetreatCategoryService;

class GetTotalHiddenRetreatCategoriesUseCase
{
    protected RetreatCategoryService $service;

    public function __construct(RetreatCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(): int
    {
        return $this->service->getTotalHiddenCategories();
    }
}
