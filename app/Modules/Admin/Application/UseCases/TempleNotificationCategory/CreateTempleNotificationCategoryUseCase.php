<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCategory;

use App\Modules\Admin\Application\DTOs\TempleNotificationCategory\TempleNotificationCategoryDTO;
use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;

class CreateTempleNotificationCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleNotificationCategoryEntity
    {
        $dto = TempleNotificationCategoryDTO::forCreate($data, $this->resolveAuthId());

        return $this->service->create($dto);
    }
}
