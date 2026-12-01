<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCategory;

use App\Modules\Admin\Application\DTOs\TempleNotificationCategory\TempleNotificationCategoryDTO;
use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleNotificationCategoryUseCase
{
    public function __construct(
        protected TempleNotificationCategoryService $service
    ) {}

    public function execute(array $data): TempleNotificationCategoryEntity
    {
        $userId = Auth::id() ? (int) Auth::id() : null;
        $dto = TempleNotificationCategoryDTO::forCreate($data, $userId);

        return $this->service->create($dto);
    }
}
