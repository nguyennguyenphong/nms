<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNotificationCategory\TempleNotificationCategoryDTO;
use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleNotificationCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleNotificationCategoryDTO::forUpdate($data, $id, $this->resolveAuthId());

        return $this->service->update($dto);
    }
}
