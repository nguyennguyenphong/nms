<?php

declare(strict_types=1);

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

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleScriptureCategoryEntity
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();
        $dto = TempleScriptureCategoryDTO::forCreate($data, $userId ? (int) $userId : null);

        return $this->service->create($dto);
    }
}
