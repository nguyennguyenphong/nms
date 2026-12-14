<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\RetreatCategory;

use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;

class GetRetreatCategoryDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected RetreatCategoryService $service
    ) {}

    public function execute(int $id): RetreatCategoryEntity
    {
        return $this->service->findById($id);
    }
}
