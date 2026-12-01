<?php

namespace App\Admin\Application\UseCases\TempleNotificationCategory;

use App\Admin\Application\DTOs\TempleNotificationCategory\TempleNotificationCategoryDTO;
use App\Admin\Domain\Entities\TempleNotificationCategory as TempleNotificationCategoryEntity;
use App\Admin\Services\TempleNotificationCategory\TempleNotificationCategoryService;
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
