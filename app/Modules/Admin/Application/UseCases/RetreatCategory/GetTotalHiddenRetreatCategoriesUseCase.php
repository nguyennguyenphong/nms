<?php

namespace App\Modules\Admin\Application\UseCases\RetreatCategory;

use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;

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
