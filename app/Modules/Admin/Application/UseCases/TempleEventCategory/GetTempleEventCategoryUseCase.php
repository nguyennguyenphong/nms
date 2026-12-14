<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;

class GetTempleEventCategoryUseCase extends BaseUseCase
{
    public function __construct(
        private readonly TempleEventCategoryService $service
    ) {}

    /**
     * @return array<int, TempleEventCategoryEntity>
     */
    public function execute(bool $onlyActive = true): array
    {
        return $onlyActive
            ? $this->service->getActive()
            : $this->service->getAll();
    }
}
