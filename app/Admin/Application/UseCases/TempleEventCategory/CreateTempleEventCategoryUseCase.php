<?php

namespace App\Admin\Application\UseCases\TempleEventCategory;

use App\Admin\Application\DTOs\TempleEventCategory\TempleEventCategoryDTO;
use App\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use App\Admin\Services\TempleEventCategory\TempleEventCategoryService;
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
