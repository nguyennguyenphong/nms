<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleScriptureCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleScriptureCategory\TempleScriptureCategoryDTO;
use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use Illuminate\Support\Facades\Auth;

class UpdateTempleScriptureCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly TempleScriptureCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $adminId = Auth::guard('admin')->id();
        $userId = $adminId !== null ? (int) $adminId : $this->resolveAuthId();
        $dto = TempleScriptureCategoryDTO::forUpdate($data, $id, $userId);

        return $this->service->update($dto);
    }
}
