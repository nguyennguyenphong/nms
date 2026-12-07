<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\DTOs\TempleEventCategory\TempleEventCategoryDTO;
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleEventCategoryUseCase
{
    public function __construct(
        private readonly TempleEventCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleEventCategoryEntity
    {
        $authId = Auth::id();
        $dto = TempleEventCategoryDTO::forCreate(
            data: $data,
            userId: $authId !== null ? (int) $authId : null,
        );

        return $this->service->create($dto);
    }
}
