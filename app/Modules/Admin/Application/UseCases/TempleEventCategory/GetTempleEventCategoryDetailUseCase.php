<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;

class GetTempleEventCategoryDetailUseCase extends BaseUseCase
{
    public function __construct(
        private readonly TempleEventCategoryService $service
    ) {}

    public function execute(int $id): TempleEventCategoryEntity
    {
        return $this->service->findById($id);
    }
}
