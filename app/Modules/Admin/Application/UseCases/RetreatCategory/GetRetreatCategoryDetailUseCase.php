<?php

namespace App\Modules\Admin\Application\UseCases\RetreatCategory;

use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;

class GetRetreatCategoryDetailUseCase
{
    protected RetreatCategoryService $service;

    public function __construct(RetreatCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): RetreatCategoryEntity
    {
        return $this->service->findById($id);
    }
}
