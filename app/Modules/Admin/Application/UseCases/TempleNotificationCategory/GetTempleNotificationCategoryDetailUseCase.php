<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCategory;

use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;

class GetTempleNotificationCategoryDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationCategoryService $service,
    ) {}

    public function execute(int $id): TempleNotificationCategoryEntity
    {
        return $this->service->findById($id);
    }
}
