<?php

namespace App\Admin\Application\UseCases\TempleScriptureCategory;

use App\Admin\Application\DTOs\TempleScriptureCategory\TempleScriptureCategoryDTO;
use App\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use App\Admin\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use Illuminate\Support\Facades\Auth;

class CreateTempleScriptureCategoryUseCase
{
    public function __construct(
        protected readonly TempleScriptureCategoryService $service
    ) {}

    public function execute(array $data): TempleScriptureCategoryEntity
    {
        $dto = TempleScriptureCategoryDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
