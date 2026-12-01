<?php

namespace App\Admin\Application\UseCases\TempleScriptureCategory;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleScriptureCategory\TempleScriptureCategoryDTO;
use App\Admin\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleScriptureCategoryUseCase
{
    public function __construct(
        protected readonly TempleScriptureCategoryService $service
    ) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = TempleScriptureCategoryDTO::forUpdate(
            data: $data,
            code: $code,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
