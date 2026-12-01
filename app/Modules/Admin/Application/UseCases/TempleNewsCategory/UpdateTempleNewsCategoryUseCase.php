<?php

namespace App\Modules\Admin\Application\UseCases\TempleNewsCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNewsCategory\TempleNewsCategoryDTO;
use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleNewsCategoryUseCase
{
    public function __construct(
        protected readonly TempleNewsCategoryService $service
    ) {}

    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleNewsCategoryDTO::forUpdate(
            id: $id,
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
