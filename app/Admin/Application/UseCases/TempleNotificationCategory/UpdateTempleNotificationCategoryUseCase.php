<?php

namespace App\Admin\Application\UseCases\TempleNotificationCategory;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleNotificationCategory\TempleNotificationCategoryDTO;
use App\Admin\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleNotificationCategoryUseCase
{
    public function __construct(
        protected TempleNotificationCategoryService $service
    ) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $userId = Auth::id() ? (int) Auth::id() : null;
        $dto = TempleNotificationCategoryDTO::forUpdate($data, $code, $userId);

        return $this->service->update($dto);
    }
}
