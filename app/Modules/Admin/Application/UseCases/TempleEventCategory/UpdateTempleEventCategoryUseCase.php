<?php

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEventCategory\TempleEventCategoryDTO;
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleEventCategoryUseCase
{
    public function __construct(
        protected readonly TempleEventCategoryService $service
    ) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = TempleEventCategoryDTO::forUpdate(
            code: $code,
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
