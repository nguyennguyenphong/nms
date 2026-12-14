<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleGalleryCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use Illuminate\Support\Facades\Auth;

class UpdateTempleGalleryCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data, ?int $userId = null): UpdateResult
    {
        $adminId = Auth::guard('admin')->id();
        $userId ??= $adminId !== null ? (int) $adminId : $this->resolveAuthId();
        $dto = TempleGalleryCategoryDTO::forUpdate($id, $data, $userId);

        return $this->service->update($dto);
    }
}
