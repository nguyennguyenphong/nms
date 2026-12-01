<?php

namespace App\Modules\Admin\Application\UseCases\TempleScriptureCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleScriptureCategory\TempleScriptureCategoryDTO;
use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleScriptureCategoryUseCase
{
    public function __construct(
        protected readonly TempleScriptureCategoryService $service
    ) {}

    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleScriptureCategoryDTO::forUpdate(
            data: $data,
            id: $id,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
