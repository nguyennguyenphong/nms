<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleEventCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleEventCategory\TempleEventCategoryDTO;
use App\Modules\Admin\Application\Services\TempleEventCategory\TempleEventCategoryService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleEventCategoryUseCase
{
    public function __construct(
        private readonly TempleEventCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $authId = Auth::id();
        $dto = TempleEventCategoryDTO::forUpdate(
            id: $id,
            data: $data,
            userId: $authId !== null ? (int) $authId : null,
        );

        return $this->service->update($dto);
    }
}
