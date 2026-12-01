<?php

namespace App\Modules\Admin\Application\UseCases\TempleScriptureCategory;

use App\Modules\Admin\Application\DTOs\TempleScriptureCategory\TempleScriptureCategoryDTO;
use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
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
