<?php

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\DTOs\TempleEventCategory\TempleEventCategoryDTO;
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleEventCategoryUseCase
{
    public function __construct(
        protected readonly TempleEventCategoryService $service
    ) {}

    public function execute(array $data): TempleEventCategoryEntity
    {
        $dto = TempleEventCategoryDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
