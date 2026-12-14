<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\RetreatCategory;

use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class GetTotalDeletedRetreatCategoriesUseCase extends BaseUseCase
{
    public function __construct(
        protected RetreatCategoryService $service
    ) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedCategories();
    }
}
